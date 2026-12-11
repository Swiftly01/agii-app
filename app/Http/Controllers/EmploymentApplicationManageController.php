<?php

namespace App\Http\Controllers;

use App\Http\Requests\Employment\UpdateEmploymentApplicationRequest;
use App\Models\EmploymentApplication;
use App\Services\Employment\EmploymentApplicationEditor;
use App\Support\NigerianStates;
use Illuminate\Http\RedirectResponse;

// Admin edit and delete of submitted employment applications
class EmploymentApplicationManageController extends Controller
{
    public function __construct(private readonly EmploymentApplicationEditor $editor) {}

    // Edit form prefilled with the submitted details
    public function edit(EmploymentApplication $application)
    {
        return view('employment.edit', [
            'application' => $application,
            'states' => NigerianStates::all(),
        ]);
    }

    public function update(UpdateEmploymentApplicationRequest $request, EmploymentApplication $application): RedirectResponse
    {
        $this->editor->update($application, $request->validated());

        return redirect()->route('admin.employment.show', $application)
            ->with('success', 'Application updated successfully.');
    }

    // Soft deletes the application, any staff profile made from it stays
    public function destroy(EmploymentApplication $application): RedirectResponse
    {
        $application->delete();

        return redirect()->route('admin.employment.index')
            ->with('success', 'Application deleted successfully.');
    }
}
