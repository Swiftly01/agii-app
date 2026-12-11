@extends('layout.layout')
@section('title', 'Edit Application - ' . $application->full_name)

@section('content')
@php
    // Plain fields per section as [name, label, type, column width, options]
    $personalFields = [
        ['position_applying_for', 'Position Applying For', 'text', 6],
        ['surname', 'Surname', 'text', 3],
        ['first_name', 'First Name', 'text', 3],
        ['other_name', 'Other Name', 'text', 3],
        ['email', 'Email', 'email', 3],
        ['contact_number', 'Contact Number', 'tel', 3],
        ['sex', 'Sex', 'select', 3, ['male' => 'Male', 'female' => 'Female']],
        ['date_of_birth', 'Date of Birth', 'date', 3],
        ['marital_status', 'Marital Status', 'select', 3, ['single' => 'Single', 'married' => 'Married', 'divorced' => 'Divorced', 'widowed' => 'Widowed']],
        ['state_of_origin', 'State of Origin', 'select', 3, $states],
        ['lga', 'LGA', 'text', 3],
        ['educational_qualification', 'Highest Qualification', 'select', 3, ['SSCE', 'OND', 'HND', 'B.Sc', 'B.A', 'M.Sc', 'MBA', 'PhD']],
        ['residential_lga_state', 'Residential LGA / State', 'text', 4],
        ['residential_address', 'Residential Address', 'textarea', 8],
    ];

    $kinFields = [
        ['next_of_kin_name', 'Next of Kin Name', 'text', 6],
        ['next_of_kin_relationship', 'Relationship', 'select', 6, ['Spouse', 'Parent', 'Sibling', 'Child', 'Other']],
        ['next_of_kin_contact', 'Contact Number', 'tel', 6],
        ['next_of_kin_address', 'Residential Address', 'textarea', 6],
        ['parent_guardian_name', 'Parent/Guardian Name', 'text', 6],
        ['parent_guardian_address', 'Parent/Guardian Address', 'textarea', 6],
    ];

    // Repeatable lists as [title, add button label, row fields of [key, label, type, column width]]
    $lists = [
        'educational_qualifications' => ['Educational Qualifications', 'Add Qualification', [
            ['institution', 'Institution', 'text', 5],
            ['qualification', 'Qualification', 'text', 4],
            ['date_obtained', 'Date Obtained', 'date', 3],
        ]],
        'professional_qualifications' => ['Professional Qualifications', 'Add Qualification', [
            ['professional_body', 'Professional Body', 'text', 5],
            ['membership_grade', 'Membership Grade', 'text', 4],
            ['year_obtained', 'Date Obtained', 'date', 3],
        ]],
        'employment_history' => ['Employment History', 'Add Employment', [
            ['organization', 'Organization', 'text', 4],
            ['address', 'Address', 'text', 4],
            ['phone', 'Phone', 'tel', 4],
            ['position', 'Position', 'text', 4],
            ['from_date', 'From', 'date', 4],
            ['to_date', 'To', 'date', 4],
        ]],
    ];
@endphp

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-edit me-2 text-primary"></i>Edit Application</h1>
            <p class="text-muted mb-0">{{ $application->full_name }} · #{{ $application->application_reference }}</p>
        </div>
        <a href="{{ route('admin.employment.show', $application) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Application
        </a>
    </div>

    @include('employment.partials.flash')

    @if ($errors->any())
        <div class="alert alert-danger">Please fix the highlighted fields and save again.</div>
    @endif

    <form method="POST" action="{{ route('admin.employment.update', $application) }}">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Personal Data</h5></div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($personalFields as $field)
                        @include('employment.partials.edit-field', ['field' => $field])
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Next of Kin</h5></div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($kinFields as $field)
                        @include('employment.partials.edit-field', ['field' => $field])
                    @endforeach
                </div>
            </div>
        </div>

        @foreach ($lists as $name => [$title, $addLabel, $fields])
            @include('employment.partials.edit-list-section', ['name' => $name, 'title' => $title, 'addLabel' => $addLabel, 'fields' => $fields])
        @endforeach

        <p class="text-muted small">Documents, signature, guarantors and status are not changed here.</p>

        <div class="d-flex gap-2 pb-5">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Changes</button>
            <a href="{{ route('admin.employment.show', $application) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Adds a blank row to a repeatable list, numbering continues after the rows already there
    document.querySelectorAll('[data-add-row]').forEach(button => {
        button.addEventListener('click', () => {
            const name = button.dataset.addRow;
            const list = document.getElementById('list-' + name);
            const html = document.getElementById('template-' + name).innerHTML;
            const index = Number(list.dataset.next);

            list.dataset.next = index + 1;
            list.insertAdjacentHTML('beforeend', html.replaceAll('__INDEX__', index));
        });
    });

    // Removes the row whose Remove button was clicked, works for rows added later too
    document.addEventListener('click', event => {
        const button = event.target.closest('[data-remove-row]');

        if (button) {
            button.closest('[data-row]').remove();
        }
    });
</script>
@endpush
