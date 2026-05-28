@php
    /** @var \App\Models\ScholarshipIndigencyForm|null $record */
@endphp

{{-- ===== SECTION 1: HEADER INFO ===== --}}
<div class="si-card">
    <h2 class="si-section-title">Assessment Header</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="si-label">Assessment Date</label>
            <input type="date" name="assessment_date" class="si-input"
                   value="{{ old('assessment_date', $record?->assessment_date?->format('Y-m-d')) }}">
        </div>
        <div>
            <label class="si-label">Reference No.</label>
            <input type="text" name="reference_no" class="si-input" placeholder="e.g. IAS-2026-001"
                   value="{{ old('reference_no', $record?->reference_no) }}">
        </div>
        <div>
            <label class="si-label">Caseworker / Focal Person</label>
            <input type="text" name="caseworker_name" class="si-input" placeholder="Full name"
                   value="{{ old('caseworker_name', $record?->caseworker_name) }}">
        </div>
    </div>
</div>

{{-- ===== SECTION 2: APPLICANT INFO ===== --}}
<div class="si-card">
    <h2 class="si-section-title">Applicant Information</h2>

    <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
        <div class="md:col-span-2">
            <label class="si-label">Surname</label>
            <input type="text" name="applicant_surname" class="si-input" placeholder="Surname"
                   value="{{ old('applicant_surname', $record?->applicant_surname) }}">
        </div>
        <div class="md:col-span-2">
            <label class="si-label">Given Name</label>
            <input type="text" name="applicant_given_name" class="si-input" placeholder="Given Name"
                   value="{{ old('applicant_given_name', $record?->applicant_given_name) }}">
        </div>
        <div class="md:col-span-1">
            <label class="si-label">Middle Name</label>
            <input type="text" name="applicant_middle_name" class="si-input" placeholder="Middle Name"
                   value="{{ old('applicant_middle_name', $record?->applicant_middle_name) }}">
        </div>
        <div class="md:col-span-1">
            <label class="si-label">Ext. (Jr./Sr.)</label>
            <input type="text" name="applicant_extension" class="si-input" placeholder="Jr./Sr."
                   value="{{ old('applicant_extension', $record?->applicant_extension) }}">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-3 mt-3">
        <div>
            <label class="si-label">Age</label>
            <input type="text" name="applicant_age" class="si-input" placeholder="Age"
                   value="{{ old('applicant_age', $record?->applicant_age) }}">
        </div>
        <div>
            <label class="si-label">Sex</label>
            <select name="applicant_sex" class="si-input">
                <option value="">— Select —</option>
                @foreach(['Male','Female'] as $s)
                    <option value="{{ $s }}" {{ old('applicant_sex', $record?->applicant_sex) === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="si-label">Civil Status</label>
            <select name="applicant_civil_status" class="si-input">
                <option value="">— Select —</option>
                @foreach(['Single','Married','Widowed','Separated','Annulled'] as $cs)
                    <option value="{{ $cs }}" {{ old('applicant_civil_status', $record?->applicant_civil_status) === $cs ? 'selected' : '' }}>{{ $cs }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="si-label">Birthdate</label>
            <input type="date" name="applicant_birthdate" class="si-input"
                   value="{{ old('applicant_birthdate', $record?->applicant_birthdate?->format('Y-m-d')) }}">
        </div>
        <div>
            <label class="si-label">Mobile No.</label>
            <input type="text" name="applicant_mobile" class="si-input" placeholder="09XX-XXX-XXXX"
                   value="{{ old('applicant_mobile', $record?->applicant_mobile) }}">
        </div>
    </div>

    <div class="mt-3">
        <label class="si-label">Present Address</label>
        <textarea name="applicant_address" class="si-input" rows="2"
                  placeholder="House No., Street, Barangay, Municipality">{{ old('applicant_address', $record?->applicant_address) }}</textarea>
    </div>
</div>

{{-- ===== SECTION 3: ACADEMIC INFO ===== --}}
<div class="si-card">
    <h2 class="si-section-title">Academic Information</h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div class="md:col-span-2">
            <label class="si-label">School / University</label>
            <input type="text" name="applicant_school" class="si-input" placeholder="Name of school"
                   value="{{ old('applicant_school', $record?->applicant_school) }}">
        </div>
        <div class="md:col-span-1">
            <label class="si-label">Course / Strand</label>
            <input type="text" name="applicant_course" class="si-input" placeholder="e.g. BSIT"
                   value="{{ old('applicant_course', $record?->applicant_course) }}">
        </div>
        <div>
            <label class="si-label">Year Level</label>
            <select name="applicant_year_level" class="si-input">
                <option value="">— Select —</option>
                @foreach(['1st Year','2nd Year','3rd Year','4th Year','5th Year','Grade 11','Grade 12','Irregular'] as $yr)
                    <option value="{{ $yr }}" {{ old('applicant_year_level', $record?->applicant_year_level) === $yr ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="mt-3 max-w-xs">
        <label class="si-label">General Weighted Average (GWA)</label>
        <input type="text" name="applicant_gwa" class="si-input" placeholder="e.g. 1.50"
               value="{{ old('applicant_gwa', $record?->applicant_gwa) }}">
    </div>
</div>

{{-- ===== SECTION 4: PARENT / GUARDIAN ===== --}}
<div class="si-card">
    <h2 class="si-section-title">Parent / Guardian Information</h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div class="md:col-span-2">
            <label class="si-label">Full Name</label>
            <input type="text" name="parent_name" class="si-input" placeholder="Parent / Guardian name"
                   value="{{ old('parent_name', $record?->parent_name) }}">
        </div>
        <div>
            <label class="si-label">Relationship to Applicant</label>
            <input type="text" name="parent_relationship" class="si-input" placeholder="e.g. Mother"
                   value="{{ old('parent_relationship', $record?->parent_relationship) }}">
        </div>
        <div>
            <label class="si-label">Occupation</label>
            <input type="text" name="parent_occupation" class="si-input" placeholder="Occupation"
                   value="{{ old('parent_occupation', $record?->parent_occupation) }}">
        </div>
    </div>
    <div class="mt-3 max-w-xs">
        <label class="si-label">Monthly Income (Combined Gross)</label>
        <input type="text" name="parent_monthly_income" class="si-input" placeholder="e.g. ₱12,000"
               value="{{ old('parent_monthly_income', $record?->parent_monthly_income) }}">
    </div>
</div>

{{-- ===== SECTION 5: IAS SCORECARD ===== --}}
<div class="si-card">
    <h2 class="si-section-title">
        Indigency Assessment Scorecard (IAS)
        <span class="text-sm font-normal text-gray-500 ml-2">— Lower score = Higher need (Max: 23 pts)</span>
    </h2>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-blue-900 text-white">
                    <th class="si-th w-8">#</th>
                    <th class="si-th">Category</th>
                    <th class="si-th">Indicators</th>
                    <th class="si-th w-24 text-center">Points</th>
                    <th class="si-th w-32 text-center">Actual Score</th>
                </tr>
            </thead>
            <tbody>

                {{-- 1. Housing --}}
                <tr class="si-score-row">
                    <td class="si-td text-center font-bold">1</td>
                    <td class="si-td font-semibold">
                        Housing Materials
                        <div class="text-xs text-gray-500 font-normal">(Walls &amp; Roof)</div>
                    </td>
                    <td class="si-td">
                        <div class="si-indicator">Light/Makeshift (Nipa, Bamboo, Scrap)</div>
                        <div class="si-indicator">Semi-Concrete / Wood</div>
                        <div class="si-indicator">Fully Concrete / Finished</div>
                    </td>
                    <td class="si-td text-center text-gray-600">1 / 2 / 3</td>
                    <td class="si-td text-center">
                        <select name="score_housing" class="si-score-select" onchange="updateTotal()">
                            <option value="">—</option>
                            <option value="1" {{ old('score_housing', $record?->score_housing) == 1 ? 'selected' : '' }}>1 – Light/Makeshift</option>
                            <option value="2" {{ old('score_housing', $record?->score_housing) == 2 ? 'selected' : '' }}>2 – Semi-Concrete</option>
                            <option value="3" {{ old('score_housing', $record?->score_housing) == 3 ? 'selected' : '' }}>3 – Fully Concrete</option>
                        </select>
                    </td>
                </tr>

                {{-- 2. Employment --}}
                <tr class="si-score-row">
                    <td class="si-td text-center font-bold">2</td>
                    <td class="si-td font-semibold">
                        Household Head
                        <div class="text-xs text-gray-500 font-normal">(Employment)</div>
                    </td>
                    <td class="si-td">
                        <div class="si-indicator">Unemployed / No Regular Income</div>
                        <div class="si-indicator">Informal Sector (Vendor, Laborer, Farmer)</div>
                        <div class="si-indicator">Regularly Employed (Private/Gov't)</div>
                    </td>
                    <td class="si-td text-center text-gray-600">1 / 2 / 3</td>
                    <td class="si-td text-center">
                        <select name="score_employment" class="si-score-select" onchange="updateTotal()">
                            <option value="">—</option>
                            <option value="1" {{ old('score_employment', $record?->score_employment) == 1 ? 'selected' : '' }}>1 – Unemployed</option>
                            <option value="2" {{ old('score_employment', $record?->score_employment) == 2 ? 'selected' : '' }}>2 – Informal Sector</option>
                            <option value="3" {{ old('score_employment', $record?->score_employment) == 3 ? 'selected' : '' }}>3 – Regularly Employed</option>
                        </select>
                    </td>
                </tr>

                {{-- 3. Income --}}
                <tr class="si-score-row">
                    <td class="si-td text-center font-bold">3</td>
                    <td class="si-td font-semibold">
                        Monthly Income
                        <div class="text-xs text-gray-500 font-normal">(Combined Gross)</div>
                    </td>
                    <td class="si-td">
                        <div class="si-indicator">Below Poverty Threshold (&lt; ₱16,038)</div>
                        <div class="si-indicator">Slightly Above (₱16,039 – ₱32,076)</div>
                        <div class="si-indicator">Stable/Middle Income (&gt; ₱32,076)</div>
                    </td>
                    <td class="si-td text-center text-gray-600">1 / 2 / 3</td>
                    <td class="si-td text-center">
                        <select name="score_income" class="si-score-select" onchange="updateTotal()">
                            <option value="">—</option>
                            <option value="1" {{ old('score_income', $record?->score_income) == 1 ? 'selected' : '' }}>1 – Below Threshold</option>
                            <option value="2" {{ old('score_income', $record?->score_income) == 2 ? 'selected' : '' }}>2 – Slightly Above</option>
                            <option value="3" {{ old('score_income', $record?->score_income) == 3 ? 'selected' : '' }}>3 – Stable/Middle</option>
                        </select>
                    </td>
                </tr>

                {{-- 4. Family Size --}}
                <tr class="si-score-row">
                    <td class="si-td text-center font-bold">4</td>
                    <td class="si-td font-semibold">
                        Family Size
                        <div class="text-xs text-gray-500 font-normal">(Dependents)</div>
                    </td>
                    <td class="si-td">
                        <div class="si-indicator">Large Family (6 or more members)</div>
                        <div class="si-indicator">Average Family (4 – 5 members)</div>
                        <div class="si-indicator">Small Family (1 – 3 members)</div>
                    </td>
                    <td class="si-td text-center text-gray-600">1 / 2 / 3</td>
                    <td class="si-td text-center">
                        <select name="score_family_size" class="si-score-select" onchange="updateTotal()">
                            <option value="">—</option>
                            <option value="1" {{ old('score_family_size', $record?->score_family_size) == 1 ? 'selected' : '' }}>1 – Large (6+)</option>
                            <option value="2" {{ old('score_family_size', $record?->score_family_size) == 2 ? 'selected' : '' }}>2 – Average (4–5)</option>
                            <option value="3" {{ old('score_family_size', $record?->score_family_size) == 3 ? 'selected' : '' }}>3 – Small (1–3)</option>
                        </select>
                    </td>
                </tr>

                {{-- 5. Water & Sanitation --}}
                <tr class="si-score-row">
                    <td class="si-td text-center font-bold">5</td>
                    <td class="si-td font-semibold">Access to Water &amp; Sanitation</td>
                    <td class="si-td">
                        <div class="si-indicator">No own faucet (buys water / shared pump)</div>
                        <div class="si-indicator">Shared faucet / Outdoor latrine</div>
                        <div class="si-indicator">Own indoor faucet and flush toilet</div>
                    </td>
                    <td class="si-td text-center text-gray-600">1 / 2 / 3</td>
                    <td class="si-td text-center">
                        <select name="score_water_sanitation" class="si-score-select" onchange="updateTotal()">
                            <option value="">—</option>
                            <option value="1" {{ old('score_water_sanitation', $record?->score_water_sanitation) == 1 ? 'selected' : '' }}>1 – No own faucet</option>
                            <option value="2" {{ old('score_water_sanitation', $record?->score_water_sanitation) == 2 ? 'selected' : '' }}>2 – Shared faucet</option>
                            <option value="3" {{ old('score_water_sanitation', $record?->score_water_sanitation) == 3 ? 'selected' : '' }}>3 – Own indoor</option>
                        </select>
                    </td>
                </tr>

                {{-- 6. Electricity --}}
                <tr class="si-score-row">
                    <td class="si-td text-center font-bold">6</td>
                    <td class="si-td font-semibold">Electricity</td>
                    <td class="si-td">
                        <div class="si-indicator">No electricity / "Jumpers" / Shared</div>
                        <div class="si-indicator">Limited / Basic electricity</div>
                        <div class="si-indicator">Fully powered with multiple appliances</div>
                    </td>
                    <td class="si-td text-center text-gray-600">1 / 2 / 3</td>
                    <td class="si-td text-center">
                        <select name="score_electricity" class="si-score-select" onchange="updateTotal()">
                            <option value="">—</option>
                            <option value="1" {{ old('score_electricity', $record?->score_electricity) == 1 ? 'selected' : '' }}>1 – No electricity</option>
                            <option value="2" {{ old('score_electricity', $record?->score_electricity) == 2 ? 'selected' : '' }}>2 – Limited/Basic</option>
                            <option value="3" {{ old('score_electricity', $record?->score_electricity) == 3 ? 'selected' : '' }}>3 – Fully powered</option>
                        </select>
                    </td>
                </tr>

                {{-- 7. Assets --}}
                <tr class="si-score-row">
                    <td class="si-td text-center font-bold">7</td>
                    <td class="si-td font-semibold">Assets / Ownership</td>
                    <td class="si-td">
                        <div class="si-indicator">No significant assets (Motorcycle, Appliances)</div>
                        <div class="si-indicator">Basic assets (Ref, TV, or Old Motorcycle)</div>
                        <div class="si-indicator">Multiple assets (Car, Laptop, Aircon)</div>
                    </td>
                    <td class="si-td text-center text-gray-600">1 / 2 / 3</td>
                    <td class="si-td text-center">
                        <select name="score_assets" class="si-score-select" onchange="updateTotal()">
                            <option value="">—</option>
                            <option value="1" {{ old('score_assets', $record?->score_assets) == 1 ? 'selected' : '' }}>1 – No significant assets</option>
                            <option value="2" {{ old('score_assets', $record?->score_assets) == 2 ? 'selected' : '' }}>2 – Basic assets</option>
                            <option value="3" {{ old('score_assets', $record?->score_assets) == 3 ? 'selected' : '' }}>3 – Multiple assets</option>
                        </select>
                    </td>
                </tr>

                {{-- 8. Vulnerability --}}
                <tr class="si-score-row">
                    <td class="si-td text-center font-bold">8</td>
                    <td class="si-td font-semibold">
                        Vulnerability
                        <div class="text-xs text-gray-500 font-normal">(Extra Risk)</div>
                    </td>
                    <td class="si-td">
                        <div class="si-indicator">Solo Parent / PWD / Senior Citizen Dependent</div>
                        <div class="si-indicator">No special vulnerability</div>
                    </td>
                    <td class="si-td text-center text-gray-600">1 / 2</td>
                    <td class="si-td text-center">
                        <select name="score_vulnerability" class="si-score-select" onchange="updateTotal()">
                            <option value="">—</option>
                            <option value="1" {{ old('score_vulnerability', $record?->score_vulnerability) == 1 ? 'selected' : '' }}>1 – With vulnerability</option>
                            <option value="2" {{ old('score_vulnerability', $record?->score_vulnerability) == 2 ? 'selected' : '' }}>2 – No vulnerability</option>
                        </select>
                    </td>
                </tr>

                {{-- TOTAL ROW --}}
                <tr class="bg-gray-100 font-bold">
                    <td class="si-td" colspan="3" style="text-align:right; padding-right:16px;">
                        TOTAL SCORE (MAX: 23)
                    </td>
                    <td class="si-td text-center" colspan="2">
                        <span id="totalScoreDisplay" class="text-2xl font-extrabold text-blue-900">—</span>
                        <div id="categoryDisplay" class="text-xs font-semibold mt-1"></div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    {{-- SCORING GUIDE --}}
    <div class="mt-4 overflow-x-auto">
        <table class="w-full text-xs border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="si-th text-left">Category</th>
                    <th class="si-th text-center">Total Points</th>
                    <th class="si-th text-left">Remarks</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-green-50">
                    <td class="si-td font-semibold text-green-800">Category A (High Priority)</td>
                    <td class="si-td text-center font-bold text-green-700">8 – 12 Points</td>
                    <td class="si-td text-green-700">First choice/priority for the Scholarship Grant</td>
                </tr>
                <tr class="bg-yellow-50">
                    <td class="si-td font-semibold text-yellow-800">Category B (Medium Priority)</td>
                    <td class="si-td text-center font-bold text-yellow-700">13 – 17 Points</td>
                    <td class="si-td text-yellow-700">Near-poor or subsistence level. Eligible if slots are still available.</td>
                </tr>
                <tr class="bg-red-50">
                    <td class="si-td font-semibold text-red-800">Category C (Low Priority)</td>
                    <td class="si-td text-center font-bold text-red-700">18 – 23 Points</td>
                    <td class="si-td text-red-700">Self-sufficient or stable. Generally not recommended for Indigent/Focused Grants.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- ===== SECTION 6: SIGNATORIES ===== --}}
<div class="si-card">
    <h2 class="si-section-title">Signatories &amp; Attestation</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="space-y-3">
            <h3 class="font-semibold text-gray-700 text-sm">Client's Attestation</h3>
            <div>
                <label class="si-label">Name of Client / Parent / Guardian</label>
                <input type="text" name="client_name_signatory" class="si-input" placeholder="Full name"
                       value="{{ old('client_name_signatory', $record?->client_name_signatory) }}">
            </div>
            <div>
                <label class="si-label">Relationship to Applicant</label>
                <input type="text" name="client_relationship" class="si-input" placeholder="e.g. Mother"
                       value="{{ old('client_relationship', $record?->client_relationship) }}">
            </div>
            <div>
                <label class="si-label">Date Signed</label>
                <input type="date" name="client_signature_date" class="si-input"
                       value="{{ old('client_signature_date', $record?->client_signature_date?->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="space-y-3">
            <h3 class="font-semibold text-gray-700 text-sm">Field Assessment</h3>
            <div>
                <label class="si-label">Date Assessment Conducted</label>
                <input type="date" name="assessment_conducted_date" class="si-input"
                       value="{{ old('assessment_conducted_date', $record?->assessment_conducted_date?->format('Y-m-d')) }}">
            </div>
        </div>
    </div>
</div>

{{-- ===== SECTION 7: VERIFIER RESULT ===== --}}
<div class="si-card">
    <h2 class="si-section-title">Verifier Result (MSWDO)</h2>

    <div class="space-y-3">
        <div>
            <label class="si-label">Result</label>
            <select name="verifier_result" class="si-input max-w-sm" id="verifierResultSelect" onchange="toggleDisqualReason()">
                <option value="">— Not yet assessed —</option>
                <option value="priority"           {{ old('verifier_result', $record?->verifier_result) === 'priority'           ? 'selected' : '' }}>For Priority Inclusion in Final Ranking</option>
                <option value="further_validation" {{ old('verifier_result', $record?->verifier_result) === 'further_validation' ? 'selected' : '' }}>For Further Validation and Checking</option>
                <option value="disqualified"       {{ old('verifier_result', $record?->verifier_result) === 'disqualified'       ? 'selected' : '' }}>Disqualified</option>
            </select>
        </div>

        <div id="disqualReasonWrap" class="{{ old('verifier_result', $record?->verifier_result) === 'disqualified' ? '' : 'hidden' }}">
            <label class="si-label">Reason for Disqualification</label>
            <input type="text" name="disqualification_reason" class="si-input max-w-lg"
                   placeholder="State reason..."
                   value="{{ old('disqualification_reason', $record?->disqualification_reason) }}">
        </div>

        <div>
            <label class="si-label">Remarks / Notes</label>
            <textarea name="remarks" class="si-input" rows="3"
                      placeholder="Additional notes or observations...">{{ old('remarks', $record?->remarks) }}</textarea>
        </div>
    </div>
</div>

{{-- ===== STYLES ===== --}}
<style>
.si-card { background:#fff; padding:20px; border-radius:12px; border:1px solid rgba(0,0,0,0.06); box-shadow:0 2px 8px rgba(0,0,0,0.05); }
.si-section-title { font-size:1rem; font-weight:700; color:#1e3a8a; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid #e0e7ff; }
.si-label { display:block; font-size:12px; font-weight:600; color:#374151; margin-bottom:4px; }
.si-input { width:100%; border:1px solid #d1d5db; border-radius:6px; padding:8px 10px; font-size:13px; color:#111827; background:#fff; }
.si-input:focus { outline:none; border-color:#2563eb; box-shadow:0 0 0 2px rgba(37,99,235,0.15); }
.si-th { border:1px solid #d1d5db; padding:8px 10px; font-size:12px; font-weight:700; }
.si-td { border:1px solid #d1d5db; padding:8px 10px; font-size:12px; vertical-align:top; }
.si-score-row:nth-child(even) { background:#f9fafb; }
.si-indicator { padding:2px 0; color:#374151; }
.si-score-select { border:1px solid #d1d5db; border-radius:6px; padding:5px 8px; font-size:12px; width:100%; background:#fff; }
.si-score-select:focus { outline:none; border-color:#2563eb; }
</style>

{{-- ===== SCRIPTS ===== --}}
<script>
function updateTotal() {
    var fields = [
        'score_housing','score_employment','score_income','score_family_size',
        'score_water_sanitation','score_electricity','score_assets','score_vulnerability'
    ];
    var total = 0;
    var allFilled = true;
    fields.forEach(function(f) {
        var el = document.querySelector('[name="' + f + '"]');
        if (el && el.value) {
            total += parseInt(el.value, 10);
        } else {
            allFilled = false;
        }
    });

    var display = document.getElementById('totalScoreDisplay');
    var catDisplay = document.getElementById('categoryDisplay');

    if (total > 0) {
        display.textContent = total + ' / 23';
        var cat, catClass;
        if (total <= 12) {
            cat = 'Category A – High Priority';
            catClass = 'text-green-700';
        } else if (total <= 17) {
            cat = 'Category B – Medium Priority';
            catClass = 'text-yellow-700';
        } else {
            cat = 'Category C – Low Priority';
            catClass = 'text-red-700';
        }
        catDisplay.textContent = cat;
        catDisplay.className = 'text-xs font-semibold mt-1 ' + catClass;
    } else {
        display.textContent = '—';
        catDisplay.textContent = '';
    }
}

function toggleDisqualReason() {
    var sel = document.getElementById('verifierResultSelect');
    var wrap = document.getElementById('disqualReasonWrap');
    if (sel && wrap) {
        wrap.classList.toggle('hidden', sel.value !== 'disqualified');
    }
}

// Run on page load to restore state
document.addEventListener('DOMContentLoaded', function() {
    updateTotal();
    toggleDisqualReason();
});
</script>
