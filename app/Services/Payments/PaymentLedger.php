<?php

namespace App\Services\Payments;

use App\Contracts\PaymentRecordSource;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;

// Reads every payment source as one list so the admin can search, filter and total them together
final class PaymentLedger
{
    // Payments newest first, narrowed by the filters
    public function paginate(PaymentFilters $filters): LengthAwarePaginator
    {
        return $this->listing($filters)
            ->paginate(config('admin_revenue.per_page'))
            ->through(fn (object $row) => PaymentRecord::fromRow($row))
            ->withQueryString();
    }

    // Every matching payment, streamed row by row so large exports stay light on memory
    public function export(PaymentFilters $filters): LazyCollection
    {
        return $this->listing($filters)
            ->cursor()
            ->map(fn (object $row) => PaymentRecord::fromRow($row));
    }

    // One payment in full, looked up through the source that owns its type
    public function find(PaymentType $type, int $id): PaymentDetail
    {
        $source = collect(config('admin_revenue.payment_sources'))
            ->map(fn (string $class) => app($class))
            ->first(fn (PaymentRecordSource $source) => $source->type() === $type);

        $detail = $source?->find($id);

        abort_if($detail === null, 404);

        return $detail;
    }

    // Platform-wide figures for the overview cards, one grouped query
    public function summary(): array
    {
        $rows = DB::query()
            ->fromSub($this->union(), 'payments')
            ->selectRaw(
                'payments.type, payments.status, COUNT(*) as records, SUM(payments.amount) as total, '
                . 'SUM(CASE WHEN payments.created_at >= ? THEN payments.amount ELSE 0 END) as month_total',
                [now()->startOfMonth()]
            )
            ->groupBy('payments.type', 'payments.status')
            ->get();

        $successful = $rows->where('status', PaymentStatus::Successful->value);
        $pending = $rows->where('status', PaymentStatus::Pending->value);

        return [
            'transactions' => (int) $rows->sum('records'),
            'revenue' => (float) $successful->sum('total'),
            'this_month' => (float) $successful->sum('month_total'),
            'pending_amount' => (float) $pending->sum('total'),
            'pending_count' => (int) $pending->sum('records'),
            'failed_count' => (int) $rows->where('status', PaymentStatus::Failed->value)->sum('records'),
            'revenue_by_type' => collect(PaymentType::cases())
                ->mapWithKeys(fn (PaymentType $type) => [
                    $type->value => (float) $successful->where('type', $type->value)->sum('total'),
                ])
                ->all(),
        ];
    }

    // Filtered, newest-first query joined with the paying user, shared by the list and the exports
    private function listing(PaymentFilters $filters): Builder
    {
        $query = DB::query()
            ->fromSub($this->union(), 'payments')
            ->join('users', 'users.id', '=', 'payments.user_id')
            ->select('payments.*', 'users.first_name', 'users.last_name', 'users.email');

        $this->applyFilters($query, $filters);

        return $query
            ->orderByDesc('payments.created_at')
            ->orderByDesc('payments.record_id');
    }

    // Every configured source stacked into a single query
    private function union(): Builder
    {
        return collect(config('admin_revenue.payment_sources'))
            ->map(fn (string $source) => app($source)->query())
            ->reduce(fn (?Builder $union, Builder $query) => $union ? $union->unionAll($query) : $query);
    }

    private function applyFilters(Builder $query, PaymentFilters $filters): void
    {
        $query
            ->when($filters->status, fn (Builder $q, $status) => $q->where('payments.status', $status->value))
            ->when($filters->type, fn (Builder $q, $type) => $q->where('payments.type', $type->value))
            ->when($filters->from, fn (Builder $q, $from) => $q->where('payments.created_at', '>=', $from->startOfDay()))
            ->when($filters->to, fn (Builder $q, $to) => $q->where('payments.created_at', '<=', $to->endOfDay()))
            ->when($filters->search, fn (Builder $q, $search) => $this->applySearch($q, $search));
    }

    // Every word must match the payer, reference or description so "john boost" narrows as expected
    private function applySearch(Builder $query, string $search): void
    {
        foreach (preg_split('/\s+/', trim($search)) as $term) {
            $query->where(fn (Builder $q) => $q
                ->where('users.first_name', 'like', "%{$term}%")
                ->orWhere('users.last_name', 'like', "%{$term}%")
                ->orWhere('users.email', 'like', "%{$term}%")
                ->orWhere('payments.reference', 'like', "%{$term}%")
                ->orWhere('payments.description', 'like', "%{$term}%"));
        }
    }
}
