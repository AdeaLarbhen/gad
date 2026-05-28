@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="scholarshipIndigencyForm()">

    <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">New Scholarship Indigency Application</h1>
        <p class="text-sm text-gray-500 mt-1">
            Encode Annex Form G1 indigency assessment for scholarship.
        </p>
    </div>

    <form method="POST"
          action="{{ route('scholarship-indigency.store') }}"
          class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 space-y-6">
        @csrf

        <x-resident-lookup />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="label">Application Date</label>
                <input type="date" name="application_date" class="form-input" value="{{ old('application_date') }}">
            </div>
            <div>
                <label class="label">Assessment Date</label>
                <input type="date" name="assessment_date" class="form-input" value="{{ old('assessment_date') }}">
            </div>
            <div>
                <label class="label">Assessor Name</label>
                <input type="text" name="assessor_name" class="form-input" value="{{ old('assessor_name') }}">
            </div>
        </div>

        <div>
            <h2 class="section-title">Applicant Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="applicant_surname" placeholder="Last Name" class="form-input" value="{{ old('applicant_surname') }}">
                <input type="text" name="applicant_given_name" placeholder="First Name" class="form-input" value="{{ old('applicant_given_name') }}">
                <input type="text" name="applicant_middle_name" placeholder="Middle Name" class="form-input" value="{{ old('applicant_middle_name') }}">
                <input type="text" name="applicant_extension" placeholder="Extension" class="form-input" value="{{ old('applicant_extension') }}">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                <input type="text" name="applicant_mobile" placeholder="Mobile No." class="form-input" value="{{ old('applicant_mobile') }}">
                <input type="email" name="applicant_email" placeholder="Email" class="form-input" value="{{ old('applicant_email') }}">
                <input type="text" name="applicant_barangay" placeholder="Barangay" class="form-input" value="{{ old('applicant_barangay') }}">
            </div>
        </div>

        <div>
            <h2 class="section-title">Indigency Scoring</h2>
            <p class="text-sm text-gray-500 mb-3">Select score per category based on home visit.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">1. Housing Materials</label>
                    <select name="household_score" class="form-input" x-model.number="scores.household">
                        <option value="">Select score</option>
                        <option value="1">1 - Light/Makeshift</option>
                        <option value="2">2 - Semi-Concrete / Wood</option>
                        <option value="3">3 - Fully Concrete / Finished</option>
                    </select>
                </div>
                <div>
                    <label class="label">2. Household Head Employment</label>
                    <select name="employment_score" class="form-input" x-model.number="scores.employment">
                        <option value="">Select score</option>
                        <option value="1">1 - Unemployed / No Regular Income</option>
                        <option value="2">2 - Informal Sector</option>
                        <option value="3">3 - Regularly Employed</option>
                    </select>
                </div>
                <div>
                    <label class="label">3. Monthly Income</label>
                    <select name="income_score" class="form-input" x-model.number="scores.income">
                        <option value="">Select score</option>
                        <option value="1">1 - Below poverty threshold</option>
                        <option value="2">2 - Slightly above threshold</option>
                        <option value="3">3 - Stable / middle income</option>
                    </select>
                </div>
                <div>
                    <label class="label">4. Family Size</label>
                    <select name="family_size_score" class="form-input" x-model.number="scores.family_size">
                        <option value="">Select score</option>
                        <option value="1">1 - 6 or more members</option>
                        <option value="2">2 - 4 to 5 members</option>
                        <option value="3">3 - 1 to 3 members</option>
                    </select>
                </div>
                <div>
                    <label class="label">5. Access to Water and Sanitation</label>
                    <select name="water_sanitation_score" class="form-input" x-model.number="scores.water_sanitation">
                        <option value="">Select score</option>
                        <option value="1">1 - No own faucet/shared pump</option>
                        <option value="2">2 - Shared faucet/outdoor latrine</option>
                        <option value="3">3 - Own faucet + flush toilet</option>
                    </select>
                </div>
                <div>
                    <label class="label">6. Electricity</label>
                    <select name="electricity_score" class="form-input" x-model.number="scores.electricity">
                        <option value="">Select score</option>
                        <option value="1">1 - None/shared/jumpers</option>
                        <option value="2">2 - Limited/basic</option>
                        <option value="3">3 - Fully powered</option>
                    </select>
                </div>
                <div>
                    <label class="label">7. Assets / Ownership</label>
                    <select name="assets_score" class="form-input" x-model.number="scores.assets">
                        <option value="">Select score</option>
                        <option value="1">1 - No significant assets</option>
                        <option value="2">2 - Basic assets</option>
                        <option value="3">3 - Multiple assets</option>
                    </select>
                </div>
                <div>
                    <label class="label">8. Vulnerability</label>
                    <select name="vulnerability_score" class="form-input" x-model.number="scores.vulnerability">
                        <option value="">Select score</option>
                        <option value="1">1 - With extra risk (solo parent/PWD/senior dependent)</option>
                        <option value="2">2 - No special vulnerability</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-blue-50 border border-blue-100 px-4 py-3">
                <div class="text-sm text-blue-800">
                    Total Score: <strong x-text="totalScore"></strong>
                    <span class="mx-2">•</span>
                    Category: <strong x-text="priorityCategory"></strong>
                </div>
            </div>
        </div>

        <div>
            <h2 class="section-title">Signatories & Verification</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="client_attestation_name" placeholder="Client/Parent/Guardian Name" class="form-input" value="{{ old('client_attestation_name') }}">
                <input type="text" name="client_relationship_to_applicant" placeholder="Relationship to Applicant" class="form-input" value="{{ old('client_relationship_to_applicant') }}">
                <input type="date" name="client_attestation_date" class="form-input" value="{{ old('client_attestation_date') }}">
                <input type="date" name="assessment_conducted_date" class="form-input" value="{{ old('assessment_conducted_date') }}">
                <input type="text" name="reviewed_by_name" placeholder="Reviewed and Verified By" class="form-input" value="{{ old('reviewed_by_name', 'DEANNE MARIE R. VALDELLON – VELASCO, RSW') }}">
                <input type="text" name="noted_by_name" placeholder="Noted By" class="form-input" value="{{ old('noted_by_name', 'HON. RONALD B. COSICO') }}">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <select name="verification_result" class="form-input">
                    <option value="">Verification Result</option>
                    <option value="priority_inclusion">For priority inclusion in final ranking</option>
                    <option value="further_validation">For further validation and checking</option>
                    <option value="disqualified">Disqualified</option>
                </select>
                <input type="text" name="verification_reason" placeholder="Disqualification reason (if any)" class="form-input" value="{{ old('verification_reason') }}">
            </div>

            <div class="mt-4">
                <textarea name="remarks" rows="3" class="form-input" placeholder="Remarks">{{ old('remarks') }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t">
            <a href="{{ route('scholarship-indigency.index') }}" class="btn-cancel">Cancel</a>
            <button type="submit" class="btn-primary">Save Application</button>
        </div>
    </form>
</div>

<script>
function scholarshipIndigencyForm() {
    return {
        scores: {
            household: null,
            employment: null,
            income: null,
            family_size: null,
            water_sanitation: null,
            electricity: null,
            assets: null,
            vulnerability: null,
        },
        get totalScore() {
            return Object.values(this.scores).reduce((sum, value) => sum + (Number(value) || 0), 0);
        },
        get priorityCategory() {
            const total = this.totalScore;
            if (total >= 8 && total <= 12) return 'Category A (High Priority)';
            if (total >= 13 && total <= 17) return 'Category B (Medium Priority)';
            if (total >= 18 && total <= 23) return 'Category C (Low Priority)';
            return 'Not yet classified';
        },
    }
}
</script>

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
.section-title {
    font-size:18px;
    font-weight:700;
    color:#111827;
    margin-bottom:8px;
}
.label {
    display:block;
    font-size:13px;
    font-weight:600;
    color:#374151;
    margin-bottom:6px;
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
