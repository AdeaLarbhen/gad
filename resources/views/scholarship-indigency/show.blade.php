@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">

    {{-- BREADCRUMB --}}
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-4 print:hidden">
        <a href="{{ route('scholarship-indigency.index') }}" class="hover:text-blue-700">Scholarship Indigency</a>
        <span>›</span>
        <span class="text-gray-800 font-semibold">{{ $scholarshipIndigency->fullName() ?: 'Record #' . $scholarshipIndigency->id }}</span>
    </div>

    {{-- ACTION BAR --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Assessment Record</h1>
            <p class="text-sm text-gray-500">Annex Form G1 – IAS for Scholarship Program</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('scholarship-indigency.edit', $scholarshipIndigency) }}"
               class="si-btn-secondary">Edit</a>
            <button onclick="window.print()" class="si-btn-primary">🖨 Print / Save PDF</button>
        </div>
    </div>

    {{-- ===== PRINTABLE FORM ===== --}}
    <div class="si-paper" id="printArea">

        {{-- HEADER --}}
        <table class="si-header-table">
            <tr>
                <td class="si-logo-cell">
                    <div class="si-logo-circle"></div>
                </td>
                <td class="si-office-cell">
                    <div class="si-office-title">
                        MUNICIPAL SOCIAL WELFARE AND DEVELOPMENT OFFICE<br>
                        <small>Municipality of Bay, Bay St. / Brgy. Baybayin Bay, Laguna<br>
                        MSWDO Annex Form G1 – Indigency Assessment Scorecard</small>
                    </div>
                </td>
                <td class="si-annex-cell">
                    Annex Form G1 – IAS for Scholarship
                </td>
            </tr>
        </table>

        {{-- NOTE --}}
        <div class="si-note">
            <strong>Note:</strong> The Registered Social Worker shall use the Indigency Scorecard to justify the
            recommendation in the Case Summary Report. Applicants falling under Category A shall be prioritized
            regardless of academic ranking, provided they meet the minimum GWA requirement and passed the
            Qualifying Examination.
        </div>

        {{-- TITLE --}}
        <div class="si-main-title">INDIGENCY ASSESSMENT SCORECARD FOR SCHOLARSHIP PROGRAM</div>
        <div class="si-instructions">
            Instructions: Score each category based on actual observation during the home visit.
            A lower total score indicates higher indigency/need.
        </div>

        {{-- APPLICANT INFO STRIP --}}
        <table class="si-info-table">
            <tr>
                <td><strong>Name:</strong> {{ $scholarshipIndigency->fullName() ?: '___________________________' }}</td>
                <td><strong>Age:</strong> {{ $scholarshipIndigency->applicant_age ?: '______' }}</td>
                <td><strong>Sex:</strong> {{ $scholarshipIndigency->applicant_sex ?: '______' }}</td>
                <td><strong>GWA:</strong> {{ $scholarshipIndigency->applicant_gwa ?: '______' }}</td>
            </tr>
            <tr>
                <td colspan="2"><strong>School:</strong> {{ $scholarshipIndigency->applicant_school ?: '___________________________' }}</td>
                <td><strong>Course:</strong> {{ $scholarshipIndigency->applicant_course ?: '___________' }}</td>
                <td><strong>Year:</strong> {{ $scholarshipIndigency->applicant_year_level ?: '______' }}</td>
            </tr>
            <tr>
                <td colspan="3"><strong>Address:</strong> {{ $scholarshipIndigency->applicant_address ?: '___________________________' }}</td>
                <td><strong>Ref No.:</strong> {{ $scholarshipIndigency->reference_no ?: '______' }}</td>
            </tr>
        </table>

        {{-- SCORECARD TABLE --}}
        <table class="si-scorecard">
            <thead>
                <tr>
                    <th style="width:5%">#</th>
                    <th style="width:22%">CATEGORY</th>
                    <th>INDICATORS</th>
                    <th style="width:12%" class="text-center">EQUIVALENT<br>POINTS</th>
                    <th style="width:12%" class="text-center">ACTUAL<br>SCORE</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $rows = [
                        [1, 'Housing Materials', '(Walls & Roof)',
                            ['Light/Makeshift (Nipa, Bamboo, Scrap)', 'Semi-Concrete / Wood', 'Fully Concrete / Finished'],
                            [1,2,3], $scholarshipIndigency->score_housing],
                        [2, 'Household Head', '(Employment)',
                            ['Unemployed / No Regular Income', 'Informal Sector (Vendor, Laborer, Farmer)', 'Regularly Employed (Private/Gov\'t)'],
                            [1,2,3], $scholarshipIndigency->score_employment],
                        [3, 'Monthly Income', '(Combined Gross)',
                            ['Below Provincial Poverty Threshold (< ₱16,038)', 'Slightly Above Threshold (₱16,039 – ₱32,076)', 'Stable/Middle Income (> ₱32,076)'],
                            [1,2,3], $scholarshipIndigency->score_income],
                        [4, 'Family Size', '(Dependents)',
                            ['Large Family (6 or more members)', 'Average Family (4 – 5 members)', 'Small Family (1 – 3 members)'],
                            [1,2,3], $scholarshipIndigency->score_family_size],
                        [5, 'Access to Water and Sanitation', '',
                            ['No own faucet (buys water / shared pump)', 'Shared faucet / Outdoor latrine', 'Own indoor faucet and flush toilet'],
                            [1,2,3], $scholarshipIndigency->score_water_sanitation],
                        [6, 'Electricity', '',
                            ['No electricity / "Jumpers" / Shared', 'Limited / Basic electricity', 'Fully powered with multiple appliances'],
                            [1,2,3], $scholarshipIndigency->score_electricity],
                        [7, 'Assets / Ownership', '',
                            ['No significant assets (Motorcycle, Appliances)', 'Basic assets (Ref, TV, or Old Motorcycle)', 'Multiple assets (Car, Laptop, Aircon)'],
                            [1,2,3], $scholarshipIndigency->score_assets],
                        [8, 'Vulnerability', '(Extra Risk)',
                            ['Solo Parent / PWD / Senior Citizen Dependent', 'No special vulnerability'],
                            [1,2], $scholarshipIndigency->score_vulnerability],
                    ];
                @endphp

                @foreach($rows as [$num, $cat, $sub, $indicators, $pts, $actual])
                <tr>
                    <td class="text-center">{{ $num }}.</td>
                    <td>
                        {{ $cat }}
                        @if($sub)<br><small>{{ $sub }}</small>@endif
                    </td>
                    <td>
                        @foreach($indicators as $ind)
                            {{ $ind }}<br>
                        @endforeach
                    </td>
                    <td class="text-center">
                        @foreach($pts as $p){{ $p }}<br>@endforeach
                    </td>
                    <td class="text-center font-bold {{ $actual ? 'text-blue-900' : 'text-gray-300' }}">
                        {{ $actual ?? '—' }}
                    </td>
                </tr>
                @endforeach

                {{-- TOTAL --}}
                <tr style="background:#f0f4ff;">
                    <td colspan="3" class="text-right font-bold pr-4">(MAX SCORE: 23)</td>
                    <td colspan="2" class="text-center font-bold text-lg">
                        TOTAL: {{ $scholarshipIndigency->total_score ?? '—' }}
                        @if($scholarshipIndigency->indigency_category)
                            <div class="text-sm">
                                @php
                                    $catColors = ['A'=>'text-green-700','B'=>'text-yellow-700','C'=>'text-red-700'];
                                    $catColor = $catColors[$scholarshipIndigency->indigency_category] ?? 'text-gray-700';
                                @endphp
                                <span class="{{ $catColor }}">{{ $scholarshipIndigency->categoryLabel() }}</span>
                            </div>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- SCORING GUIDE --}}
        <table class="si-scorecard" style="margin-top:10px; font-size:10px;">
            <thead>
                <tr>
                    <th colspan="3" class="text-center">SCORING GUIDE FOR SELECTION:</th>
                </tr>
                <tr>
                    <th style="width:30%">Category</th>
                    <th style="width:20%" class="text-center">Total Actual Points</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Category A (High Priority)</td>
                    <td class="text-center">8 – 12 Points</td>
                    <td>These families should be the first choice/priority for the Scholarship Grant</td>
                </tr>
                <tr>
                    <td>Category B (Medium Priority)</td>
                    <td class="text-center">13 – 17 Points</td>
                    <td>Near-poor or subsistence level. Eligible if slots are still available</td>
                </tr>
                <tr>
                    <td>Category C (Low Priority)</td>
                    <td class="text-center">18 – 23 Points</td>
                    <td>Self-sufficient or stable. Generally, not recommended for Indigent/Focused Grants.</td>
                </tr>
            </tbody>
        </table>

        {{-- SIGNATORIES --}}
        <div class="si-section-heading">SIGNATORIES AND ATTESTATION</div>
        <table class="si-scorecard">
            <tr>
                <th style="width:50%">Client's Attestation:</th>
                <th>Field Assessment Conducted By:</th>
            </tr>
            <tr>
                <td>
                    I, the undersigned, hereby certify that the information I provided regarding our household's
                    socio-economic status is true and correct to the best of my knowledge. I understand that any
                    misrepresentation or falsification of data recorded in this scorecard shall be a ground for
                    the immediate disqualification from my CHILD/Dependent from the Municipal Scholarship Program.
                    <br><br>
                    <strong>{{ $scholarshipIndigency->client_name_signatory ?: '[NAME OF CLIENT / PARENT / GUARDIAN]' }}</strong>
                    <br><br>
                    <div class="text-center">
                        _______________________________<br>
                        Signature over Printed Name
                    </div>
                    <br>
                    Relationship to Applicant: <strong>{{ $scholarshipIndigency->client_relationship ?: '________________________' }}</strong>
                    <br><br>
                    Date: <strong>{{ optional($scholarshipIndigency->client_signature_date)->format('F d, Y') ?: '________________________' }}</strong>
                </td>
                <td>
                    I hereby certify that the above scores are based on actual home visitation and interview
                    conducted on <strong>{{ optional($scholarshipIndigency->assessment_conducted_date)->format('F d, Y') ?: '____________________' }}</strong>.
                    <br><br><br><br>
                    <div class="text-center">
                        _______________________________<br>
                        Signature over Printed Name
                    </div>
                    <br>
                    <strong>{{ $scholarshipIndigency->caseworker_name ?: 'MSWD Community Worker / Case Worker / Designated Focal Person' }}</strong>
                </td>
            </tr>
            <tr>
                <td>
                    <strong>Reviewed and Verified By:</strong>
                    <br><br><br>
                    <div class="text-center">
                        <strong>DEANNE MARIE R. VALDELLON – VELASCO, RSW</strong><br>
                        MGDH – MSWDO I
                    </div>
                </td>
                <td>
                    <strong>Noted By:</strong>
                    <br><br><br>
                    <div class="text-center">
                        <strong>HON. RONALD B. COSICO</strong><br>
                        Local Chief Executive
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    This section is exclusively for the Verifier (MSWDO)
                    <table style="margin-top:6px; width:100%; border-collapse:collapse;">
                        <tr>
                            <td style="border:1px solid #000; padding:6px; width:90px; font-weight:bold;">RESULTS:</td>
                            <td style="border:1px solid #000; padding:6px;">
                                @php
                                    $vr = $scholarshipIndigency->verifier_result ?? '';
                                @endphp
                                <div>
                                    <span style="display:inline-block;width:13px;height:13px;border:1px solid #000;margin-right:5px;vertical-align:middle;background:{{ $vr === 'priority' ? '#1e3a8a' : 'transparent' }};"></span>
                                    For priority inclusion in the final ranking for the Municipal Scholarship Program
                                </div>
                                <div style="margin-top:5px;">
                                    <span style="display:inline-block;width:13px;height:13px;border:1px solid #000;margin-right:5px;vertical-align:middle;background:{{ $vr === 'further_validation' ? '#1e3a8a' : 'transparent' }};"></span>
                                    For Further Validation and Checking for the Other Qualifications Criteria
                                </div>
                                <div style="margin-top:5px;">
                                    <span style="display:inline-block;width:13px;height:13px;border:1px solid #000;margin-right:5px;vertical-align:middle;background:{{ $vr === 'disqualified' ? '#1e3a8a' : 'transparent' }};"></span>
                                    Disqualified
                                    @if($scholarshipIndigency->disqualification_reason)
                                        (Reason: <strong>{{ $scholarshipIndigency->disqualification_reason }}</strong>)
                                    @else
                                        (Reason: ________________________________)
                                    @endif
                                </div>
                                @if($scholarshipIndigency->remarks)
                                    <div style="margin-top:8px; font-size:11px; color:#555;">
                                        <strong>Remarks:</strong> {{ $scholarshipIndigency->remarks }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- FOOTER --}}
        <div class="si-footer">
            Page 1 of 1<br>
            Municipal Government of Bay<br>
            IV-A, Quezon St. Brgy. San Antonio Bay, Laguna
        </div>

    </div>{{-- end si-paper --}}

</div>

{{-- ===== STYLES ===== --}}
<style>
/* Screen styles */
.si-btn-primary {
    background:#1e3a8a; color:#fff; padding:9px 18px; border-radius:8px;
    text-decoration:none; border:none; cursor:pointer; font-size:13px; font-weight:600;
}
.si-btn-primary:hover { background:#1e40af; }
.si-btn-secondary {
    background:#e5e7eb; color:#111827; padding:9px 18px; border-radius:8px;
    text-decoration:none; font-size:13px; font-weight:600;
}
.si-btn-secondary:hover { background:#d1d5db; }

/* Paper */
.si-paper {
    background:#fff;
    padding:24px;
    border-radius:12px;
    border:1px solid #e5e7eb;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    font-family: Arial, sans-serif;
    color:#000;
    font-size:12px;
    line-height:1.5;
}

/* Header table */
.si-header-table { width:100%; border-collapse:collapse; margin-bottom:10px; }
.si-header-table td { border:1px solid #000; padding:6px; vertical-align:middle; }
.si-logo-cell { width:90px; text-align:center; }
.si-logo-circle {
    width:60px; height:60px; border-radius:50%; border:1px solid #000;
    display:inline-block; background:#f0f4ff;
}
.si-office-cell { text-align:center; }
.si-office-title { font-size:12px; line-height:1.4; font-weight:bold; }
.si-office-title small { font-size:10px; font-weight:normal; }
.si-annex-cell { width:180px; text-align:center; font-size:12px; font-weight:bold; }

/* Note */
.si-note { font-size:11px; line-height:1.5; margin-bottom:8px; text-align:justify; }

/* Title */
.si-main-title { text-align:center; font-weight:bold; font-size:16px; margin:8px 0 4px; text-transform:uppercase; }
.si-instructions { text-align:center; font-size:11px; margin-bottom:10px; }

/* Info strip */
.si-info-table { width:100%; border-collapse:collapse; margin-bottom:10px; font-size:11px; }
.si-info-table td { border:1px solid #000; padding:4px 6px; }

/* Scorecard */
.si-scorecard { width:100%; border-collapse:collapse; }
.si-scorecard th, .si-scorecard td {
    border:1px solid #000; padding:5px 6px; font-size:11px; vertical-align:top;
}
.si-scorecard th { text-align:center; font-weight:bold; background:#e8edf5; }

/* Section heading */
.si-section-heading {
    text-align:center; font-weight:bold; font-size:14px;
    margin:12px 0 6px; text-transform:uppercase;
}

/* Footer */
.si-footer { margin-top:12px; text-align:center; font-size:10px; color:#555; }

/* Print styles */
@media print {
    body { background:#fff !important; }
    .main { margin:0 !important; padding:0 !important; }
    .sidebar, .topbar, .footer, .print\:hidden { display:none !important; }
    .si-paper {
        box-shadow:none !important;
        border:none !important;
        padding:10px !important;
        border-radius:0 !important;
    }
    .max-w-5xl { max-width:100% !important; }
}
</style>
@endsection
