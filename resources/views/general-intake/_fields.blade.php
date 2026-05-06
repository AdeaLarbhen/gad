@php
    /** @var \App\Models\GeneralIntakeForm|null $record */
    $selectedCategories = old('category', $record?->category ?? []);
    $selectedSupports = old('supporting_info', $record?->supporting_info ?? []);
    $benSame = (string) old('beneficiary_same_as_above', $record?->beneficiary_same_as_above ? '1' : '0') === '1';
@endphp

<div class="card-box">
    <h2 class="section-title">Header</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label>Date of Interview</label>
            <input type="date" name="date_of_interview" class="input" value="{{ old('date_of_interview', $record?->date_of_interview?->format('Y-m-d')) }}">
        </div>
        <div>
            <label>Intake Interview No</label>
            <input type="text" name="intake_interview_no" class="input" value="{{ old('intake_interview_no', $record?->intake_interview_no) }}">
        </div>
        <div>
            <label>Other Referral</label>
            <input type="text" name="other_referral" class="input" value="{{ old('other_referral', $record?->other_referral) }}">
        </div>
    </div>
</div>

<div class="card-box">
    <h2 class="section-title">Category</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-sm">
        @php
            $categories = ['AICS','Educational','Medical','Burial','Emergency Shelter','Food Assistance','Assistive Devices','Social Work','Cash Assistance','Family Food Packs'];
        @endphp
        @foreach($categories as $category)
            <label><input type="checkbox" name="category[]" value="{{ $category }}" {{ in_array($category, $selectedCategories, true) ? 'checked' : '' }}> {{ $category }}</label>
        @endforeach
    </div>
</div>

<div class="card-box">
    <h2 class="section-title">Impormasyon ng Kinatawan o Kliyente</h2>

    <div class="grid grid-cols-1 md:grid-cols-6 gap-3">

        <!-- SURNAME -->
        <input class="input" name="client_surname" placeholder="Surname"
            value="{{ old('client_surname', $record?->client_surname) }}">

        <!-- GIVEN NAME -->
        <input class="input" name="client_given_name" placeholder="Given Name"
            value="{{ old('client_given_name', $record?->client_given_name) }}">

        <!-- MIDDLE NAME -->
        <input class="input" name="client_middle_name" placeholder="Middle Name"
            value="{{ old('client_middle_name', $record?->client_middle_name) }}">

        <!-- NAME EXTENSION (NEW DROPDOWN) -->
        <select class="input" name="client_extension">
            <option value="">Extension</option>
            @foreach(['Jr','Sr','I','II','III','IV','V'] as $ext)
                <option value="{{ $ext }}"
                    {{ old('client_extension', $record?->client_extension) == $ext ? 'selected' : '' }}>
                    {{ $ext }}
                </option>
            @endforeach
        </select>

        <!-- AGE -->
        <input class="input" name="client_age" placeholder="Age"
            value="{{ old('client_age', $record?->client_age) }}">

        <!-- GENDER (UPDATED DROPDOWN) -->
        <select class="input" name="client_sex">
            <option value="">Gender</option>
            @foreach(['Male','Female'] as $gender)
                <option value="{{ $gender }}"
                    {{ old('client_sex', $record?->client_sex) == $gender ? 'selected' : '' }}>
                    {{ $gender }}
                </option>
            @endforeach
        </select>

        <!-- NICKNAME -->
        <input class="input" name="client_nickname" placeholder="Nickname"
            value="{{ old('client_nickname', $record?->client_nickname) }}">

        <!-- CIVIL STATUS -->
        <select class="input" name="client_civil_status">
            <option value="">Civil Status</option>
            @foreach(['Single','Married','Widowed','Separated','Divorced','Live-in'] as $status)
                <option value="{{ $status }}"
                    {{ old('client_civil_status', $record?->client_civil_status) == $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <!-- BIRTHDATE -->
        <input class="input" type="date" name="client_birthdate"
            value="{{ old('client_birthdate', $record?->client_birthdate?->format('Y-m-d')) }}">

        <!-- PLACE OF BIRTH -->
        <input class="input" name="client_place_of_birth" placeholder="Place of Birth"
            value="{{ old('client_place_of_birth', $record?->client_place_of_birth) }}">

        <!-- RELIGION (SEARCHABLE) -->
        <input list="religionList" class="input" name="client_religion"
            placeholder="Religion"
            value="{{ old('client_religion', $record?->client_religion) }}">

        <datalist id="religionList">
            <option value="Roman Catholic">
            <option value="Iglesia Ni Cristo">
            <option value="Born Again Christian">
            <option value="Protestant">
            <option value="Evangelical">
            <option value="Aglipayan (Philippine Independent Church)">
            <option value="Seventh-day Adventist">
            <option value="Jehovah's Witnesses">
            <option value="Islam">
            <option value="Buddhism">
            <option value="Hinduism">
            <option value="Atheist">
            <option value="Agnostic">
        </datalist>

        <!-- SKILLS -->
        <input class="input" name="client_skills_hobby" placeholder="Skills/Hobby"
            value="{{ old('client_skills_hobby', $record?->client_skills_hobby) }}">

        <!-- ADDRESS -->
        <input class="input md:col-span-6" name="client_present_address"
            placeholder="Present Address"
            value="{{ old('client_present_address', $record?->client_present_address) }}">

        <!-- CONTACTS -->
        <input class="input" name="client_landline" placeholder="Landline"
            value="{{ old('client_landline', $record?->client_landline) }}">

        <input class="input" name="client_mobile" placeholder="Mobile"
            value="{{ old('client_mobile', $record?->client_mobile) }}">

        <input class="input" name="client_email" placeholder="Email Address"
            value="{{ old('client_email', $record?->client_email) }}">

        <!-- EDUCATION -->
        <input class="input" name="client_educational_attainment"
            placeholder="Educational Attainment"
            value="{{ old('client_educational_attainment', $record?->client_educational_attainment) }}">

        <!-- JOB -->
        <input class="input" name="client_trabaho" placeholder="Trabaho"
            value="{{ old('client_trabaho', $record?->client_trabaho) }}">

        <!-- INCOME -->
        <input class="input" name="client_buwanang_kita" placeholder="Buwanang Kita"
            value="{{ old('client_buwanang_kita', $record?->client_buwanang_kita) }}">

    </div>
</div>

<div class="card-box">
    <h2 class="section-title">Impormasyon ng Benepisyaryo o Pasyente</h2>

    <input type="hidden" name="beneficiary_same_as_above" value="0">

    <label class="text-sm">
        <input type="checkbox"
               name="beneficiary_same_as_above"
               value="1"
               {{ $benSame ? 'checked' : '' }}>
        Same as Above name, please put X
    </label>

    <div class="grid grid-cols-1 md:grid-cols-6 gap-3 mt-3">

        <!-- SURNAME -->
        <input class="input" name="beneficiary_surname" placeholder="Surname"
            value="{{ old('beneficiary_surname', $record?->beneficiary_surname) }}">

        <!-- GIVEN NAME -->
        <input class="input" name="beneficiary_given_name" placeholder="Given Name"
            value="{{ old('beneficiary_given_name', $record?->beneficiary_given_name) }}">

        <!-- MIDDLE NAME -->
        <input class="input" name="beneficiary_middle_name" placeholder="Middle Name"
            value="{{ old('beneficiary_middle_name', $record?->beneficiary_middle_name) }}">

        <!-- EXTENSION (UPDATED) -->
        <select class="input" name="beneficiary_extension">
            <option value="">Extension</option>
            @foreach(['Jr','Sr','I','II','III','IV','V'] as $ext)
                <option value="{{ $ext }}"
                    {{ old('beneficiary_extension', $record?->beneficiary_extension) == $ext ? 'selected' : '' }}>
                    {{ $ext }}
                </option>
            @endforeach
        </select>

        <!-- AGE -->
        <input class="input" name="beneficiary_age" placeholder="Age"
            value="{{ old('beneficiary_age', $record?->beneficiary_age) }}">

        <!-- GENDER (NEW) -->
        <select class="input" name="beneficiary_sex">
            <option value="">Gender</option>
            @foreach(['Male','Female'] as $gender)
                <option value="{{ $gender }}"
                    {{ old('beneficiary_sex', $record?->beneficiary_sex) == $gender ? 'selected' : '' }}>
                    {{ $gender }}
                </option>
            @endforeach
        </select>

        <!-- RELATION -->
        <input class="input" name="beneficiary_relasyon"
            placeholder="Relasyon sa Kliyente"
            value="{{ old('beneficiary_relasyon', $record?->beneficiary_relasyon) }}">

        <!-- CIVIL STATUS -->
        <select class="input" name="beneficiary_civil_status">
            <option value="">Civil Status</option>
            @foreach(['Single','Married','Widowed','Separated','Divorced','Live-in'] as $status)
                <option value="{{ $status }}"
                    {{ old('beneficiary_civil_status', $record?->beneficiary_civil_status) == $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <!-- BIRTHDATE -->
        <input class="input" type="date" name="beneficiary_birthdate"
            value="{{ old('beneficiary_birthdate', $record?->beneficiary_birthdate?->format('Y-m-d')) }}">

        <!-- PLACE OF BIRTH -->
        <input class="input" name="beneficiary_place_of_birth"
            placeholder="Place of Birth"
            value="{{ old('beneficiary_place_of_birth', $record?->beneficiary_place_of_birth) }}">

        <!-- RELIGION (SEARCHABLE) -->
        <input list="beneficiaryReligionList" class="input"
            name="beneficiary_religion"
            placeholder="Religion"
            value="{{ old('beneficiary_religion', $record?->beneficiary_religion) }}">

        <datalist id="beneficiaryReligionList">
            <option value="Roman Catholic">
            <option value="Iglesia Ni Cristo">
            <option value="Born Again Christian">
            <option value="Protestant">
            <option value="Evangelical">
            <option value="Aglipayan (Philippine Independent Church)">
            <option value="Seventh-day Adventist">
            <option value="Jehovah's Witnesses">
            <option value="Islam">
            <option value="Buddhism">
            <option value="Hinduism">
            <option value="Atheist">
            <option value="Agnostic">
        </datalist>

        <!-- WORK -->
        <input class="input" name="beneficiary_trabaho" placeholder="Trabaho"
            value="{{ old('beneficiary_trabaho', $record?->beneficiary_trabaho) }}">

        <!-- SKILLS -->
        <input class="input md:col-span-3"
            name="beneficiary_skills_hobby"
            placeholder="Skills/Hobby"
            value="{{ old('beneficiary_skills_hobby', $record?->beneficiary_skills_hobby) }}">

        <!-- INCOME -->
        <input class="input md:col-span-3"
            name="beneficiary_buwanang_kita"
            placeholder="Buwanang Kita"
            value="{{ old('beneficiary_buwanang_kita', $record?->beneficiary_buwanang_kita) }}">

        <!-- ADDRESS -->
        <input class="input md:col-span-6"
            name="beneficiary_address"
            placeholder="Address"
            value="{{ old('beneficiary_address', $record?->beneficiary_address) }}">

    </div>
</div>

<div class="card-box">
    <h2 class="section-title">Komposisyon ng Pamilya (5 rows)</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="th">Name</th><th class="th">Age</th><th class="th">Date of Birth</th><th class="th">Sex</th><th class="th">Relationship</th><th class="th">Education</th><th class="th">Occupation / Income</th>
                </tr>
            </thead>
            <tbody>
            @for($i = 0; $i < 5; $i++)
                @php
                    $fam = $record?->family_composition[$i] ?? [];
                    $fname = old("family_name.$i", $fam['name'] ?? '');
                    $fage = old("family_age.$i", $fam['age'] ?? '');
                    $fbirth = old("family_birthdate.$i", $fam['birthdate'] ?? '');
                    $fsex = old("family_sex.$i", $fam['sex'] ?? '');
                    $frel = old("family_relationship.$i", $fam['relationship'] ?? '');
                    $fedu = old("family_education.$i", $fam['education'] ?? '');
                    $focc = old("family_occupation_income.$i", $fam['occupation_income'] ?? '');
                @endphp
                <tr>
                    <td class="td"><input class="input" name="family_name[]" value="{{ $fname }}"></td>
                    <td class="td"><input class="input" name="family_age[]" value="{{ $fage }}"></td>
                    <td class="td"><input class="input" name="family_birthdate[]" value="{{ $fbirth }}"></td>
                    <td class="td"><input class="input" name="family_sex[]" value="{{ $fsex }}"></td>
                    <td class="td"><input class="input" name="family_relationship[]" value="{{ $frel }}"></td>
                    <td class="td"><input class="input" name="family_education[]" value="{{ $fedu }}"></td>
                    <td class="td"><input class="input" name="family_occupation_income[]" value="{{ $focc }}"></td>
                </tr>
            @endfor
            </tbody>
        </table>
    </div>
</div>

<div class="card-box">
    <h2 class="section-title">Other Supporting Information</h2>
    @php
        $supports = ['Solo Parent','Recovering Person who used Drugs','4Ps Beneficiary','PWD','Senior Citizen','Others'];
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-sm">
        @foreach($supports as $support)
            <label><input type="checkbox" name="supporting_info[]" value="{{ $support }}" {{ in_array($support, $selectedSupports, true) ? 'checked' : '' }}> {{ $support }}</label>
        @endforeach
    </div>
</div>
