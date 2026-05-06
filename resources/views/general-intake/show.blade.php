@extends('layouts.app')

@section('content')
<div class="mb-4 no-print">
    <a href="{{ route('general-intake.index') }}" class="btn-back">Back to Records</a>
    <button onclick="window.print()" class="btn-print">Print Form</button>
</div>

<div class="container">
<table>
<tr>
<td class="center no-border">
    <b>Republic of the Philippines</b><br>
    Province of Laguna<br>
    Municipality of Paete<br>
    <b>MUNICIPAL SOCIAL WELFARE AND DEVELOPMENT OFFICE</b><br>
    GENERAL INTAKE FORM (as of July 1, 2024)
</td>

<td width="250">
    <b>Date of Interview</b>
    <table>
        <tr>
            <td class="center">{{ optional($generalIntakeForm->date_of_interview)->format('m') }}</td>
            <td class="center">{{ optional($generalIntakeForm->date_of_interview)->format('d') }}</td>
            <td class="center">{{ optional($generalIntakeForm->date_of_interview)->format('Y') }}</td>
        </tr>
    </table>
    <br>
    <b>INTAKE INTERVIEW NO:</b> {{ $generalIntakeForm->intake_interview_no }}
</td>
</tr>
</table>

<table>
<tr><td colspan="8"><b>CATEGORY:</b></td></tr>
<tr>
@php
    $cat = $generalIntakeForm->category ?? [];
    $has = fn ($v) => in_array($v, $cat, true) ? 'X' : '';
@endphp
<td>{{ $has('AICS') }} AICS</td>
<td>{{ $has('Educational') }} Educational</td>
<td>{{ $has('Medical') }} Medical</td>
<td>{{ $has('Burial') }} Burial</td>
<td>{{ $has('Emergency Shelter') }} Emergency Shelter</td>
<td>{{ $has('Food Assistance') }} Food Assistance</td>
<td>{{ $has('Assistive Devices') }} Assistive Devices</td>
<td>{{ $has('Social Work') }} Social Work</td>
</tr>
<tr>
<td>{{ $has('Cash Assistance') }} Cash Assistance</td>
<td>{{ $has('Family Food Packs') }} Family Food Packs</td>
<td colspan="6">OTHER REFERRAL: {{ $generalIntakeForm->other_referral }}</td>
</tr>
</table>

<table>
<tr><td colspan="6" class="center bold">IMPORMASYON NG KINATAWAN O KLIYENTE</td></tr>
<tr>
<td>Surname<br>{{ $generalIntakeForm->client_surname }}</td>
<td>Given Name<br>{{ $generalIntakeForm->client_given_name }}</td>
<td>Middle Name<br>{{ $generalIntakeForm->client_middle_name }}</td>
<td>Extension<br>{{ $generalIntakeForm->client_extension }}</td>
<td>Age<br>{{ $generalIntakeForm->client_age }}</td>
<td>Sex<br>{{ $generalIntakeForm->client_sex }}</td>
</tr>
<tr>
<td>Nickname<br>{{ $generalIntakeForm->client_nickname }}</td>
<td>Civil Status<br>{{ $generalIntakeForm->client_civil_status }}</td>
<td>Birthdate<br>{{ optional($generalIntakeForm->client_birthdate)->format('Y-m-d') }}</td>
<td>Place of Birth<br>{{ $generalIntakeForm->client_place_of_birth }}</td>
<td>Religion<br>{{ $generalIntakeForm->client_religion }}</td>
<td>Skills/Hobby<br>{{ $generalIntakeForm->client_skills_hobby }}</td>
</tr>
<tr><td colspan="6">Present Address (House No., Street, Barangay, Municipality, Province)<br>{{ $generalIntakeForm->client_present_address }}</td></tr>
<tr>
<td>Landline<br>{{ $generalIntakeForm->client_landline }}</td>
<td>Mobile<br>{{ $generalIntakeForm->client_mobile }}</td>
<td>Email Address<br>{{ $generalIntakeForm->client_email }}</td>
<td>Educational Attainment<br>{{ $generalIntakeForm->client_educational_attainment }}</td>
<td>Trabaho<br>{{ $generalIntakeForm->client_trabaho }}</td>
<td>Buwanang Kita<br>{{ $generalIntakeForm->client_buwanang_kita }}</td>
</tr>
</table>

<table>
<tr><td colspan="6" class="center bold">IMPORMASYON NG BENEPISYARYO O PASYENTE</td></tr>
<tr><td colspan="6">{{ $generalIntakeForm->beneficiary_same_as_above ? 'X' : '' }} Same as Above name, please put X</td></tr>
<tr>
<td>Surname<br>{{ $generalIntakeForm->beneficiary_surname }}</td>
<td>Given Name<br>{{ $generalIntakeForm->beneficiary_given_name }}</td>
<td>Middle Name<br>{{ $generalIntakeForm->beneficiary_middle_name }}</td>
<td>Extension<br>{{ $generalIntakeForm->beneficiary_extension }}</td>
<td>Age<br>{{ $generalIntakeForm->beneficiary_age }}</td>
<td>Sex<br>{{ $generalIntakeForm->beneficiary_sex }}</td>
</tr>
<tr>
<td>Relasyon sa Kliyente<br>{{ $generalIntakeForm->beneficiary_relasyon }}</td>
<td>Civil Status<br>{{ $generalIntakeForm->beneficiary_civil_status }}</td>
<td>Birthdate<br>{{ optional($generalIntakeForm->beneficiary_birthdate)->format('Y-m-d') }}</td>
<td>Place of Birth<br>{{ $generalIntakeForm->beneficiary_place_of_birth }}</td>
<td>Religion<br>{{ $generalIntakeForm->beneficiary_religion }}</td>
<td>Trabaho<br>{{ $generalIntakeForm->beneficiary_trabaho }}</td>
</tr>
<tr>
<td colspan="3">Skills/Hobby<br>{{ $generalIntakeForm->beneficiary_skills_hobby }}</td>
<td colspan="3">Buwanang Kita<br>{{ $generalIntakeForm->beneficiary_buwanang_kita }}</td>
</tr>
<tr><td colspan="6">Address<br>{{ $generalIntakeForm->beneficiary_address }}</td></tr>
</table>

<table>
<tr><td colspan="7" class="center bold">KOMPOSISYON NG PAMILYA</td></tr>
<tr class="small center">
<th>Name</th><th>Age</th><th>Date of Birth</th><th>Sex</th><th>Relationship</th><th>Education</th><th>Occupation / Income</th>
</tr>
@php $rows = $generalIntakeForm->family_composition ?? []; @endphp
@for($i = 0; $i < 5; $i++)
    @php $r = $rows[$i] ?? []; @endphp
    <tr>
        <td>{{ $r['name'] ?? '' }}</td>
        <td>{{ $r['age'] ?? '' }}</td>
        <td>{{ $r['birthdate'] ?? '' }}</td>
        <td>{{ $r['sex'] ?? '' }}</td>
        <td>{{ $r['relationship'] ?? '' }}</td>
        <td>{{ $r['education'] ?? '' }}</td>
        <td>{{ $r['occupation_income'] ?? '' }}</td>
    </tr>
@endfor
</table>

<table>
<tr><td colspan="6"><b>OTHER SUPPORTING INFORMATION</b></td></tr>
@php
    $support = $generalIntakeForm->supporting_info ?? [];
    $hs = fn ($v) => in_array($v, $support, true) ? 'X' : '';
@endphp
<tr>
<td>{{ $hs('Solo Parent') }} Solo Parent</td>
<td>{{ $hs('Recovering Person who used Drugs') }} Recovering Person who used Drugs</td>
<td>{{ $hs('4Ps Beneficiary') }} 4Ps Beneficiary</td>
<td>{{ $hs('PWD') }} PWD</td>
<td>{{ $hs('Senior Citizen') }} Senior Citizen</td>
<td>{{ $hs('Others') }} Others</td>
</tr>
<tr>
<td colspan="6" class="small">
Ang impormasyong nakalap ay mananatiling kumpidensyal at gagamitin lamang para sa MSWD records.
</td>
</tr>
</table>

<table>
<tr>
<td width="50%">
Client Signature<br><div class="signature"></div>Signature over Printed Name of Client
</td>
<td width="25%">Right Thumbmark of Applicant<br><div class="thumbmark"></div></td>
<td width="25%">Interviewed By<br><div class="signature"></div></td>
</tr>
<tr>
<td colspan="3" class="center">
Reviewed and Approved By:<br><br>
<b>DEANNE MARIE R. VALDELLON-VELASCO, RSW</b><br>MSWDO
</td>
</tr>
</table>
</div>

<style>
body { font-family: Arial, sans-serif; font-size: 11px; }
.container { width: 920px; margin: auto; border: 1px solid black; padding: 10px; background: #fff; }
table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
td, th { border: 1px solid black; padding: 4px; vertical-align: top; }
.no-border { border: none; }
.center { text-align: center; }
.bold { font-weight: bold; }
.small { font-size: 10px; }
.signature { height: 60px; }
.thumbmark { height: 60px; border: 1px solid black; }
.btn-back, .btn-print { display: inline-block; border: none; padding: 8px 12px; border-radius: 8px; text-decoration: none; cursor: pointer; }
.btn-back { background: #e5e7eb; color: #111827; }
.btn-print { background: #2563eb; color: #fff; }
@media print {
    .no-print, .sidebar, .topbar, .footer { display: none !important; }
    .main { margin: 0 !important; padding: 0 !important; }
    .container { border: 1px solid black; width: 100%; }
}
</style>
@endsection
