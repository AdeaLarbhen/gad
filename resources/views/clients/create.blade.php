<x-app-layout>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Client Encoding</h1>
    <p class="text-sm text-gray-500">Register new MSWD client</p>
</div>

<div class="card-box max-w-6xl mx-auto">

<form method="POST" action="{{ route('clients.store') }}" class="space-y-10">
@csrf

<!-- ================= ERRORS ================= -->
@if ($errors->any())
<div class="bg-red-100 text-red-700 p-4 rounded-lg">
    <ul class="text-sm list-disc ml-5">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


{{-- =========================================================
    PART 1: PERSONAL + DEMOGRAPHICS + CONTACT
========================================================= --}}
<div class="bg-white p-5 rounded-lg border">

    <h2 class="text-lg font-bold mb-4 text-gray-800">Step 1: Basic Information</h2>

    <!-- ================= PERSONAL ================= -->
    <h3 class="section-title">Personal Information</h3>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <input type="text" name="first_name" value="{{ old('first_name') }}"
            placeholder="First Name" class="input" required>

        <input type="text" name="middle_name" value="{{ old('middle_name') }}"
            placeholder="Middle Name" class="input">

        <input type="text" name="last_name" value="{{ old('last_name') }}"
            placeholder="Last Name" class="input" required>

        <input type="date" name="birthdate" value="{{ old('birthdate') }}"
            class="input" required>

        <select name="gender" class="input" required>
            <option value="">Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <select name="civil_status" class="input">
            <option value="">Civil Status</option>
            <option>Single</option>
            <option>Married</option>
            <option>Widowed</option>
            <option>Separated</option>
        </select>

        <input type="text" name="religion" value="{{ old('religion') }}"
            placeholder="Religion" class="input">

        <input type="text" name="nationality" value="{{ old('nationality') }}"
            placeholder="Nationality" class="input">

    </div>

    <div class="mt-3 text-xs text-blue-600 bg-blue-50 p-2 rounded">
        ⚠ Age group (Youth / Adult / Senior Citizen) is automatically computed.
    </div>

    <!-- ================= DEMOGRAPHICS ================= -->
    <h3 class="section-title mt-6">Demographic Details</h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <input type="text" name="occupation" value="{{ old('occupation') }}"
            placeholder="Occupation" class="input">

        <input type="text" name="monthly_income" value="{{ old('monthly_income') }}"
            placeholder="Monthly Income" class="input">

        <select name="education" class="input">
            <option value="">Education</option>
            <option>Elementary</option>
            <option>High School</option>
            <option>Senior High</option>
            <option>College Graduate</option>
            <option>Vocational</option>
        </select>

        <select name="employment_status" class="input">
            <option value="">Employment Status</option>
            <option>Employed</option>
            <option>Unemployed</option>
            <option>Self-employed</option>
            <option>Student</option>
        </select>

        <select name="sector" class="input">
            <option value="">Sector</option>
            <option>Urban Poor</option>
            <option>PWD</option>
            <option>Solo Parent</option>
            <option>Women</option>
        </select>

        <input type="number" name="household_size" value="{{ old('household_size') }}"
            placeholder="Household Size" class="input">

    </div>

    <!-- ================= CONTACT ================= -->
    <h3 class="section-title mt-6">Contact Information</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <input type="text" name="contact_number" value="{{ old('contact_number') }}"
            placeholder="Contact Number" class="input">

        <input type="email" name="email" value="{{ old('email') }}"
            placeholder="Email Address" class="input">

        <input type="text" name="address" value="{{ old('address') }}"
            placeholder="Full Address" class="input md:col-span-2">

    </div>

</div>


{{-- =========================================================
    PART 2: FAMILY + SPECIAL + CASE
========================================================= --}}
<div class="bg-white p-5 rounded-lg border">

    <h2 class="text-lg font-bold mb-4 text-gray-800">Step 2: Case Information</h2>

    <!-- ================= FAMILY ================= -->
    <h3 class="section-title">Family / Household</h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <input type="text" name="head_of_family" value="{{ old('head_of_family') }}"
            placeholder="Head of Family" class="input">

        <input type="text" name="relationship" value="{{ old('relationship') }}"
            placeholder="Relationship" class="input">

        <input type="text" name="family_income" value="{{ old('family_income') }}"
            placeholder="Family Income" class="input">

    </div>

    <!-- ================= SPECIAL ================= -->
    <h3 class="section-title mt-6">Special Categories</h3>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">

        @foreach([
            'is_pwd' => 'PWD',
            'is_pregnant' => 'Pregnant',
            'is_solo_parent' => 'Solo Parent',
            'is_4ps' => '4Ps',
            'is_indigenous' => 'Indigenous'
        ] as $name => $label)

        <label class="flex items-center gap-2">
            <input type="hidden" name="{{ $name }}" value="0">
            <input type="checkbox" name="{{ $name }}" value="1">
            {{ $label }}
        </label>

        @endforeach

    </div>

    <div class="mt-2 text-xs text-gray-500 bg-gray-50 p-2 rounded">
        ✔ Youth / Adult / Senior Citizen is automatically computed.
    </div>

    <!-- ================= CASE ================= -->
    <h3 class="section-title mt-6">Case / Assistance Details</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <select name="assistance_type" class="input">
            <option value="">Type of Assistance</option>
            <option>Financial</option>
            <option>Medical</option>
            <option>Burial</option>
            <option>Educational</option>
            <option>Livelihood</option>
        </select>

        <textarea name="case_description"
            rows="4"
            class="input md:col-span-2"
            placeholder="Case Description">{{ old('case_description') }}</textarea>

    </div>

</div>

<!-- ================= BUTTON ================= -->
<div class="flex justify-end border-t pt-6">
    <button class="btn-primary">Save Client</button>
</div>

</form>
</div>

<style>
.section-title {
    font-size: 1.05rem;
    font-weight: 600;
    margin: 15px 0 10px;
    border-bottom: 2px solid #e5e7eb;
    padding-bottom: 5px;
}

.input {
    width: 100%;
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
}

.input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 1px #2563eb;
}

.btn-primary {
    background: #2563eb;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
}
.btn-primary:hover {
    background: #1e40af;
}
</style>

</x-app-layout>