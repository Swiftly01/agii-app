<?php

namespace App\Http\Controllers;

use App\Enums\BoostStatus;
use App\Http\Requests\Admin\BoostListRequest;
use App\Models\BoostSubscription;
use App\Services\Boost\BoostDirectory;

class AdminBoostController extends Controller
{
    public function __construct(private readonly BoostDirectory $directory) {}

    // Boost subscriptions with the products they lift, expiry and amount paid
    public function index(BoostListRequest $request)
    {
        return view('admin.boosts.index', [
            'boosts' => $this->directory->paginate($request->search(), $request->status()),
            'totals' => $this->directory->totals(),
            'statuses' => BoostStatus::cases(),
        ]);
    }

    // One boost subscription in full with the vendor's boost history
    public function show(BoostSubscription $boost)
    {
        return view('admin.boosts.show', [
            'boost' => $this->directory->detail($boost),
            'history' => $this->directory->history($boost),
        ]);
    }
}
