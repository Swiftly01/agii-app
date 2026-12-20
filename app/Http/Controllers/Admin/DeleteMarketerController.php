<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\MarketerDeletionException;
use App\Http\Controllers\Controller;
use App\Models\Marketer;
use App\Services\Marketer\MarketerDeletion;
use Illuminate\Http\RedirectResponse;

class DeleteMarketerController extends Controller
{
    public function __invoke(Marketer $marketer, MarketerDeletion $deletion): RedirectResponse
    {
        $name = $marketer->user?->full_name ?: 'The marketer';

        try {
            $deletion->handle($marketer, auth()->user());
        } catch (MarketerDeletionException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.marketers.index')->with('success', "{$name} has been deleted.");
    }
}
