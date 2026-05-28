@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">Edit Scholarship Indigency Application</h1>
        <p class="text-sm text-gray-500 mt-1">
            Update Annex Form G1 indigency assessment details.
        </p>
    </div>

    <form method="POST"
          action="{{ route('scholarship-indigency.update', $scholarshipIndigency) }}"
          class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <x-resident-lookup />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="date" name="application_date" class="form-input" value="{{ old('application_date', optional($scholarshipIndigency->application_date)->format('Y-m-d')) }}">
            <input type="date" name="assessment_date" class="form-input" value="{{ old('assessment_date', optional($scholarshipIndigency->assessment_date)->format('Y-m-d')) }}">
            <input type="text" name="assessor_name" class="form-input" value="{{ old('assessor_name', $scholarshipIndigency->assessor_name) }}" placeholder="Assessor Name">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="applicant_surname" class="form-input" value="{{ old('applicant_surname', $scholarshipIndigency->applicant_surname) }}" placeholder="Last Name">
            <input type="text" name="applicant_given_name" class="form-input" value="{{ old('applicant_given_name', $scholarshipIndigency->applicant_given_name) }}" placeholder="First Name">
            <input type="text" name="applicant_middle_name" class="form-input" value="{{ old('applicant_middle_name', $scholarshipIndigency->applicant_middle_name) }}" placeholder="Middle Name">
            <input type="text" name="applicant_extension" class="form-input" value="{{ old('applicant_extension', $scholarshipIndigency->applicant_extension) }}" placeholder="Extension">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="applicant_mobile" class="form-input" value="{{ old('applicant_mobile', $scholarshipIndigency->applicant_mobile) }}" placeholder="Mobile No.">
            <input type="email" name="applicant_email" class="form-input" value="{{ old('applicant_email', $scholarshipIndigency->applicant_email) }}" placeholder="Email">
            <input type="text" name="applicant_barangay" class="form-input" value="{{ old('applicant_barangay', $scholarshipIndigency->applicant_barangay) }}" placeholder="Barangay">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <select name="household_score" class="form-input">
                <option value="">Housing Materials Score</option>
                <option value="1" @selected(old('household_score', $scholarshipIndigency->household_score) == 1)>1</option>
                <option value="2" @selected(old('household_score', $scholarshipIndigency->household_score) == 2)>2</option>
                <option value="3" @selected(old('household_score', $scholarshipIndigency->household_score) == 3)>3</option>
            </select>
            <select name="employment_score" class="form-input">
                <option value="">Employment Score</option>
                <option value="1" @selected(old('employment_score', $scholarshipIndigency->employment_score) == 1)>1</option>
                <option value="2" @selected(old('employment_score', $scholarshipIndigency->employment_score) == 2)>2</option>
                <option value="3" @selected(old('employment_score', $scholarshipIndigency->employment_score) == 3)>3</option>
            </select>
            <select name="income_score" class="form-input">
                <option value="">Income Score</option>
                <option value="1" @selected(old('income_score', $scholarshipIndigency->income_score) == 1)>1</option>
                <option value="2" @selected(old('income_score', $scholarshipIndigency->income_score) == 2)>2</option>
                <option value="3" @selected(old('income_score', $scholarshipIndigency->income_score) == 3)>3</option>
            </select>
            <select name="family_size_score" class="form-input">
                <option value="">Family Size Score</option>
                <option value="1" @selected(old('family_size_score', $scholarshipIndigency->family_size_score) == 1)>1</option>
                <option value="2" @selected(old('family_size_score', $scholarshipIndigency->family_size_score) == 2)>2</option>
                <option value="3" @selected(old('family_size_score', $scholarshipIndigency->family_size_score) == 3)>3</option>
            </select>
            <select name="water_sanitation_score" class="form-input">
                <option value="">Water & Sanitation Score</option>
                <option value="1" @selected(old('water_sanitation_score', $scholarshipIndigency->water_sanitation_score) == 1)>1</option>
                <option value="2" @selected(old('water_sanitation_score', $scholarshipIndigency->water_sanitation_score) == 2)>2</option>
                <option value="3" @selected(old('water_sanitation_score', $scholarshipIndigency->water_sanitation_score) == 3)>3</option>
            </select>
            <select name="electricity_score" class="form-input">
                <option value="">Electricity Score</option>
                <option value="1" @selected(old('electricity_score', $scholarshipIndigency->electricity_score) == 1)>1</option>
                <option value="2" @selected(old('electricity_score', $scholarshipIndigency->electricity_score) == 2)>2</option>
                <option value="3" @selected(old('electricity_score', $scholarshipIndigency->electricity_score) == 3)>3</option>
            </select>
            <select name="assets_score" class="form-input">
                <option value="">Assets Score</option>
                <option value="1" @selected(old('assets_score', $scholarshipIndigency->assets_score) == 1)>1</option>
                <option value="2" @selected(old('assets_score', $scholarshipIndigency->assets_score) == 2)>2</option>
                <option value="3" @selected(old('assets_score', $scholarshipIndigency->assets_score) == 3)>3</option>
            </select>
            <select name="vulnerability_score" class="form-input">
                <option value="">Vulnerability Score</option>
                <option value="1" @selected(old('vulnerability_score', $scholarshipIndigency->vulnerability_score) == 1)>1</option>
                <option value="2" @selected(old('vulnerability_score', $scholarshipIndigency->vulnerability_score) == 2)>2</option>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="text" name="client_attestation_name" class="form-input" value="{{ old('client_attestation_name', $scholarshipIndigency->client_attestation_name) }}" placeholder="Client/Guardian Name">
            <input type="text" name="client_relationship_to_applicant" class="form-input" value="{{ old('client_relationship_to_applicant', $scholarshipIndigency->client_relationship_to_applicant) }}" placeholder="Relationship to Applicant">
            <input type="date" name="client_attestation_date" class="form-input" value="{{ old('client_attestation_date', optional($scholarshipIndigency->client_attestation_date)->format('Y-m-d')) }}">
            <input type="date" name="assessment_conducted_date" class="form-input" value="{{ old('assessment_conducted_date', optional($scholarshipIndigency->assessment_conducted_date)->format('Y-m-d')) }}">
            <input type="text" name="reviewed_by_name" class="form-input" value="{{ old('reviewed_by_name', $scholarshipIndigency->reviewed_by_name) }}" placeholder="Reviewed By">
            <input type="text" name="noted_by_name" class="form-input" value="{{ old('noted_by_name', $scholarshipIndigency->noted_by_name) }}" placeholder="Noted By">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <select name="verification_result" class="form-input">
                <option value="">Verification Result</option>
                <option value="priority_inclusion" @selected(old('verification_result', $scholarshipIndigency->verification_result) === 'priority_inclusion')>For priority inclusion in final ranking</option>
                <option value="further_validation" @selected(old('verification_result', $scholarshipIndigency->verification_result) === 'further_validation')>For further validation and checking</option>
                <option value="disqualified" @selected(old('verification_result', $scholarshipIndigency->verification_result) === 'disqualified')>Disqualified</option>
            </select>
            <input type="text" name="verification_reason" class="form-input" value="{{ old('verification_reason', $scholarshipIndigency->verification_reason) }}" placeholder="Disqualification reason (if any)">
        </div>

        <textarea name="remarks" rows="3" class="form-input" placeholder="Remarks">{{ old('remarks', $scholarshipIndigency->remarks) }}</textarea>

        <div class="flex justify-end gap-3 pt-4 border-t">
            <a href="{{ route('scholarship-indigency.index') }}" class="btn-cancel">Cancel</a>
            <button type="submit" class="btn-primary">Update Application</button>
        </div>
    </form>
</div>

<style>
.form-input {
    width:100%;
    border:1px solid #d1d5db;
    border-radius:12px;
    padding:12px 14px;
    font-size:14px;
    transition:.2s;
}
.form-input:focus {
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,.1);
}
.btn-primary {
    background:#2563eb;
    color:white;
    padding:10px 18px;
    border-radius:10px;
    font-weight:600;
}
.btn-cancel {
    background:#e5e7eb;
    color:#111827;
    padding:10px 18px;
    border-radius:10px;
    font-weight:600;
    text-decoration:none;
}
</style>
@endsection
