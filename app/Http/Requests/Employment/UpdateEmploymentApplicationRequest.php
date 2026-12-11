<?php

namespace App\Http\Requests\Employment;

use Illuminate\Foundation\Http\FormRequest;

// Validates an admin editing the details of a submitted employment application
class UpdateEmploymentApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            // Personal data
            'position_applying_for' => 'required|string|max:255',
            'surname' => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'other_name' => 'nullable|string|max:100',
            'email' => 'required|email|max:255',
            'sex' => 'required|in:male,female',
            'date_of_birth' => 'required|date|before:today',
            'state_of_origin' => 'required|string|max:100',
            'lga' => 'required|string|max:100',
            'marital_status' => 'required|in:single,married,divorced,widowed',
            'educational_qualification' => 'required|string|max:255',
            'residential_address' => 'required|string|max:500',
            'residential_lga_state' => 'required|string|max:100',
            'contact_number' => 'required|string|max:20',

            // Next of kin
            'next_of_kin_name' => 'required|string|max:255',
            'next_of_kin_relationship' => 'required|string|max:100',
            'next_of_kin_contact' => 'required|string|max:20',
            'next_of_kin_address' => 'required|string|max:500',
            'parent_guardian_name' => 'nullable|string|max:255',
            'parent_guardian_address' => 'nullable|string|max:500',

            // Educational qualifications
            'educational_qualifications' => 'nullable|array',
            'educational_qualifications.*.institution' => 'nullable|string|max:255',
            'educational_qualifications.*.qualification' => 'nullable|string|max:255',
            'educational_qualifications.*.date_obtained' => 'nullable|date',

            // Professional qualifications
            'professional_qualifications' => 'nullable|array',
            'professional_qualifications.*.professional_body' => 'nullable|string|max:255',
            'professional_qualifications.*.membership_grade' => 'nullable|string|max:100',
            'professional_qualifications.*.year_obtained' => 'nullable|date',

            // Employment history
            'employment_history' => 'nullable|array',
            'employment_history.*.organization' => 'nullable|string|max:255',
            'employment_history.*.address' => 'nullable|string|max:500',
            'employment_history.*.phone' => 'nullable|string|max:20',
            'employment_history.*.position' => 'nullable|string|max:255',
            'employment_history.*.from_date' => 'nullable|date',
            'employment_history.*.to_date' => 'nullable|date',
        ];
    }
}
