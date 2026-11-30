<?php

namespace App\Http\Controllers;

use App\Enums\SpotlightStatus;
use App\Http\Requests\Admin\SpotlightListRequest;
use App\Models\HeroSpotlight;
use App\Services\Spotlight\SpotlightDirectory;

class AdminSpotlightController extends Controller
{
    public function __construct(private readonly SpotlightDirectory $directory) {}

    // Vendors in the homepage hero with the listing they showcase, expiry and what they paid
    public function index(SpotlightListRequest $request)
    {
        return view('admin.spotlight.index', [
            'spotlights' => $this->directory->paginate($request->search(), $request->status()),
            'totals' => $this->directory->totals(),
            'statuses' => SpotlightStatus::cases(),
        ]);
    }

    // One spotlight slot in full with the vendor's payment history
    public function show(HeroSpotlight $spotlight)
    {
        return view('admin.spotlight.show', [
            'spotlight' => $this->directory->detail($spotlight),
            'payments' => $this->directory->payments($spotlight),
        ]);
    }
}
