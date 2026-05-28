@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Scholarship Indigency - Annex Form G1</h1>
            <p class="text-sm text-gray-500">Printable assessment form view.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('scholarship-indigency.edit', $scholarshipIndigency) }}"
               class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                Edit
            </a>
            <button onclick="window.print()"
                    class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm font-semibold hover:bg-black">
                Print
            </button>
        </div>
    </div>

    <div class="paper-wrap">
        <div class="paper">
            <table class="top-header">
                <tr>
                    <td class="logo-box"><div class="logo"></div></td>
                    <td>
                        <div class="office-title">
                            MUNICIPAL SOCIAL WELFARE AND DEVELOPMENT OFFICE<br>
                            <small>
                                Municipality of Bay, Bay St. / Brgy. Baybayin Bay, Laguna<br>
                                MSWDO Annex Form G1 - Indigency Assessment Scorecard
                            </small>
                        </div>
                    </td>
                    <td class="annex">Annex Form G1 – IAS for Scholarship</td>
                </tr>
            </table>

            <div class="note">
                <strong>Note:</strong> The Registered Social Worker shall use the Indigency Scorecard to justify the recommendation in the Case Summary Report. Applicants falling under Category A shall be prioritized regardless of academic ranking, provided they meet the minimum GWA requirement and passed the Qualifying Examination.
            </div>

            <div class="main-title">INDIGENCY ASSESSMENT SCORECARD FOR SCHOLARSHIP PROGRAM</div>
            <div class="instructions">
                Instructions: Score each category based on actual observation during the home visit. A lower total score indicates higher indigency/need.
            </div>

            <table class="scorecard">
                <tr>
                    <th width="5%">#</th>
                    <th width="22%">CATEGORY</th>
                    <th>INDICATORS</th>
                    <th width="10%">EQUIVALENT<br>POINTS</th>
                    <th width="10%">ACTUAL<br>SCORE</th>
                </tr>
                <tr>
                    <td class="center">1.</td>
                    <td>Housing Materials<br><span class="small">(Walls & Roof)</span></td>
                    <td>Light/Makeshift (Nipa, Bamboo, Scrap)<br>Semi-Concrete / Wood<br>Fully Concrete / Finished</td>
                    <td class="center">1<br>2<br>3</td>
                    <td class="center">{{ $scholarshipIndigency->household_score }}</td>
                </tr>
                <tr>
                    <td class="center">2.</td>
                    <td>Household Head<br><span class="small">(Employment)</span></td>
                    <td>Unemployed / No Regular Income<br>Informal Sector (Vendor, Laborer, Farmer)<br>Regularly Employed (Private/Gov't)</td>
                    <td class="center">1<br>2<br>3</td>
                    <td class="center">{{ $scholarshipIndigency->employment_score }}</td>
                </tr>
                <tr>
                    <td class="center">3.</td>
                    <td>Monthly Income<br><span class="small">(Combined Gross)</span></td>
                    <td>Below Provincial Poverty Threshold (mas mababa sa ₱16,038)<br>Slightly Above Threshold (₱16,039 to ₱32,076)<br>Stable/Middle Income (mas mataas sa halaga na ₱32,076)</td>
                    <td class="center">1<br>2<br>3</td>
                    <td class="center">{{ $scholarshipIndigency->income_score }}</td>
                </tr>
                <tr>
                    <td class="center">4.</td>
                    <td>Family Size<br><span class="small">(Dependents)</span></td>
                    <td>Large Family (6 or more members)<br>Average Family (4 - 5 members)<br>Small Family (1 - 3 members)</td>
                    <td class="center">1<br>2<br>3</td>
                    <td class="center">{{ $scholarshipIndigency->family_size_score }}</td>
                </tr>
                <tr>
                    <td class="center">5.</td>
                    <td>Access to Water and<br>Sanitation</td>
                    <td>No own faucet (buys water/shared pump)<br>Shared faucet / Outdoor latrine<br>Own indoor faucet and flush toilet</td>
                    <td class="center">1<br>2<br>3</td>
                    <td class="center">{{ $scholarshipIndigency->water_sanitation_score }}</td>
                </tr>
                <tr>
                    <td class="center">6.</td>
                    <td>Electricity</td>
                    <td>No electricity / "Jumpers" / Shared<br>Limited/Basic electricity<br>Fully powered with multiple appliances</td>
                    <td class="center">1<br>2<br>3</td>
                    <td class="center">{{ $scholarshipIndigency->electricity_score }}</td>
                </tr>
                <tr>
                    <td class="center">7.</td>
                    <td>Assets / Ownership</td>
                    <td>No significant assets (Motorcycle, Appliances)<br>Basic assets (Ref, TV, or Old Motorcycle)<br>Multiple assets (Car, Laptop, Aircon)</td>
                    <td class="center">1<br>2<br>3</td>
                    <td class="center">{{ $scholarshipIndigency->assets_score }}</td>
                </tr>
                <tr>
                    <td class="center">8.</td>
                    <td>Vulnerability<br><span class="small">(Extra Risk)</span></td>
                    <td>Solo Parent / PWD / Senior Citizen Dependent<br>No special vulnerability</td>
                    <td class="center">1<br>2</td>
                    <td class="center">{{ $scholarshipIndigency->vulnerability_score }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="bold">(MAX SCORE: 23)</td>
                    <td colspan="2" class="center bold">
                        TOTAL SCORE: {{ $scholarshipIndigency->total_score }}<br>
                        {{ $scholarshipIndigency->priority_category }}
                    </td>
                </tr>
            </table>

            <table class="score-guide">
                <tr><th colspan="3" class="center">SCORING GUIDE FOR SELECTION:</th></tr>
                <tr><th width="30%">Category</th><th width="20%">Total Actual Points</th><th>Remarks</th></tr>
                <tr><td>Category A (High Priority)</td><td class="center">8 – 12 Points</td><td>These families should be the first choice/priority for the Scholarship Grant</td></tr>
                <tr><td>Category B (Medium Priority)</td><td class="center">13 – 17 Points</td><td>Near-poor or subsistence level. Eligible if slots are still available.</td></tr>
                <tr><td>Category C (Low Priority)</td><td class="center">18 – 23 Points</td><td>Self-sufficient or stable. Generally, not recommended for Indigent/Focused Grants.</td></tr>
            </table>

            <div class="section-title">SIGNATORIES AND ATTESTATION</div>

            <table class="signatures">
                <tr>
                    <th width="50%">Client’s Attestation:</th>
                    <th>Field Assessment Conducted By:</th>
                </tr>
                <tr>
                    <td>
                        I, the undersigned, hereby certify that the information I provided regarding our household’s socio-economic status is true and correct to the best of my knowledge.
                        <br><br>
                        {{ $scholarshipIndigency->client_attestation_name ?: '[NAME OF CLIENT / PARENT / GUARDIAN]' }}
                        <br><br><br>
                        <div class="center">_______________________________<br>Signature over Printed Name</div>
                        <br>
                        Relationship to Applicant: {{ $scholarshipIndigency->client_relationship_to_applicant ?: '__________________' }}
                        <br><br>
                        Date: {{ optional($scholarshipIndigency->client_attestation_date)->format('M d, Y') ?: '__________________' }}
                    </td>
                    <td>
                        I hereby certify that the above scores are based on actual home visitation and interview conducted on {{ optional($scholarshipIndigency->assessment_conducted_date)->format('M d, Y') ?: '__________________' }}.
                        <br><br><br><br>
                        <div class="center">_______________________________<br>Signature over Printed Name</div>
                        <br>
                        {{ $scholarshipIndigency->assessor_name ?: 'MSWD Community Worker/ Case Worker/ Designated Focal Person' }}
                    </td>
                </tr>
                <tr>
                    <td>
                        <strong>Reviewed and Verified By:</strong><br><br><br>
                        <div class="center">
                            <strong>{{ $scholarshipIndigency->reviewed_by_name ?: 'DEANNE MARIE R. VALDELLON – VELASCO, RSW' }}</strong><br>
                            MGDH – MSWDO I
                        </div>
                    </td>
                    <td>
                        <strong>Noted By:</strong><br><br><br>
                        <div class="center">
                            <strong>{{ $scholarshipIndigency->noted_by_name ?: 'HON. RONALD B. COSICO' }}</strong><br>
                            Local Chief Executive
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        This section is exclusively for the Verifier (MSWDO)
                        <table style="margin-top:5px; width:100%; border-collapse:collapse;">
                            <tr>
                                <td width="100" style="border:1px solid #000; padding:5px;">RESULTS:</td>
                                <td style="border:1px solid #000; padding:5px;">
                                    <div><span class="checkbox {{ $scholarshipIndigency->verification_result === 'priority_inclusion' ? 'checked' : '' }}"></span> For priority inclusion in the final ranking for the Municipal Scholarship Program</div>
                                    <div style="margin-top:5px;"><span class="checkbox {{ $scholarshipIndigency->verification_result === 'further_validation' ? 'checked' : '' }}"></span> For Further Validation and Checking for the Other Qualifications Criteria</div>
                                    <div style="margin-top:5px;"><span class="checkbox {{ $scholarshipIndigency->verification_result === 'disqualified' ? 'checked' : '' }}"></span> Disqualified (Reason: {{ $scholarshipIndigency->verification_reason ?: '______________________________' }})</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <div class="footer">
                Page 1 of 1<br>
                Municipal Government of Bay<br>
                IV-A, Quezon St. Brgy. San Antonio Bay, Laguna
            </div>
        </div>
    </div>
</div>

<style>
.paper-wrap { overflow-x:auto; }
.paper{ width:850px; margin:auto; background:#fff; padding:18px; border:1px solid #000; color:#000; }
.top-header{ width:100%; border-collapse:collapse; margin-bottom:8px; }
.top-header td{ border:1px solid #000; padding:5px; vertical-align:middle; }
.logo-box{ width:90px; text-align:center; }
.logo{ width:55px; height:55px; border-radius:50%; border:1px solid #000; display:inline-block; }
.office-title{ text-align:center; font-size:12px; line-height:1.4; font-weight:bold; }
.office-title small{ font-size:10px; font-weight:normal; }
.annex{ width:180px; text-align:center; font-size:12px; font-weight:bold; }
.note{ font-size:11px; line-height:1.4; margin-top:5px; margin-bottom:8px; text-align:justify; }
.main-title{ text-align:center; font-weight:bold; font-size:18px; margin-top:10px; text-transform:uppercase; }
.instructions{ text-align:center; font-size:11px; margin-bottom:8px; }
table{ width:100%; border-collapse:collapse; }
.scorecard th, .scorecard td{ border:1px solid #000; padding:4px; font-size:11px; vertical-align:top; }
.scorecard th{ text-align:center; font-weight:bold; }
.center{ text-align:center; }
.bold{ font-weight:bold; }
.small{ font-size:10px; }
.score-guide{ margin-top:10px; }
.score-guide th, .score-guide td{ border:1px solid #000; padding:4px; font-size:10px; }
.section-title{ text-align:center; font-weight:bold; margin-top:12px; margin-bottom:5px; font-size:16px; }
.signatures th, .signatures td{ border:1px solid #000; padding:6px; vertical-align:top; font-size:11px; }
.footer{ margin-top:10px; text-align:center; font-size:10px; }
.checkbox{ display:inline-block; width:12px; height:12px; border:1px solid #000; margin-right:5px; vertical-align:middle; }
.checkbox.checked{ background:#111; }

@media print {
    .sidebar, .topbar, .footer, .bg-white.rounded-2xl.border, .main > :first-child { display:none !important; }
    .main { margin:0 !important; padding:0 !important; }
    .paper { border:none; width:100%; }
}
</style>
@endsection
