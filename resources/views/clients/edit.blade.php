<x-app-layout>

<div class="max-w-6xl mx-auto py-6 space-y-6">

    <!-- HEADER -->
    <div class="card-box flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Client Profile
            </h1>
            <p class="text-sm text-gray-500">
                Update MSWD eGov client information
            </p>
        </div>

        <a href="{{ route('clients.show', $client->id) }}" class="btn-secondary">
            View Profile
        </a>
    </div>

    <!-- FORM -->
    <form method="POST" action="{{ route('clients.update', $client->id) }}" class="space-y-8">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg">
                <ul class="list-disc ml-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ================= PERSONAL ================= -->
        <div class="card-box">
            <h2 class="section-title">Personal Information</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <input type="text" name="first_name"
                    value="{{ old('first_name', $client->first_name) }}"
                    placeholder="First Name" class="input" required>

                <input type="text" name="middle_name"
                    value="{{ old('middle_name', $client->middle_name) }}"
                    placeholder="Middle Name" class="input">

                <input type="text" name="last_name"
                    value="{{ old('last_name', $client->last_name) }}"
                    placeholder="Last Name" class="input" required>

                <input type="date" name="birthdate"
                    value="{{ old('birthdate', $client->birthdate) }}"
                    class="input">

                <select name="gender" class="input" required>
                    <option value="">Gender</option>
                    <option value="Male" {{ old('gender', $client->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $client->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>

                <select name="civil_status" class="input">
                    <option value="">Civil Status</option>
                    @foreach(['Single','Married','Widowed','Separated'] as $status)
                        <option value="{{ $status }}"
                            {{ old('civil_status', $client->civil_status) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>

                <input type="text" name="religion"
                    value="{{ old('religion', $client->religion) }}"
                    placeholder="Religion" class="input">

                <input type="text" name="nationality"
                    value="{{ old('nationality', $client->nationality) }}"
                    placeholder="Nationality" class="input">

            </div>

            <div class="mt-3 text-xs text-gray-500 bg-gray-50 p-2 rounded">
                Age category (Youth / Adult / Senior) is automatically computed.
            </div>
        </div>

        <!-- ================= DEMOGRAPHICS ================= -->
        <div class="card-box">
            <h2 class="section-title">Demographic Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <input type="text" name="occupation"
                    value="{{ old('occupation', $client->occupation) }}"
                    placeholder="Occupation" class="input">

                <input type="text" name="monthly_income"
                    value="{{ old('monthly_income', $client->monthly_income) }}"
                    placeholder="Monthly Income" class="input">

                <select name="education" class="input">
                    <option value="">Educational Attainment</option>
                    @foreach(['Elementary','High School','Senior High','College Graduate','Vocational'] as $edu)
                        <option value="{{ $edu }}"
                            {{ old('education', $client->education) == $edu ? 'selected' : '' }}>
                            {{ $edu }}
                        </option>
                    @endforeach
                </select>

                <select name="employment_status" class="input">
                    <option value="">Employment Status</option>
                    @foreach(['Employed','Unemployed','Self-employed','Student'] as $emp)
                        <option value="{{ $emp }}"
                            {{ old('employment_status', $client->employment_status) == $emp ? 'selected' : '' }}>
                            {{ $emp }}
                        </option>
                    @endforeach
                </select>

                <!-- ✅ UPDATED SECTOR (WITH ADULT) -->
                <select name="sector" class="input">
                    <option value="">Sector</option>
                    @foreach(['Urban Poor','Senior Citizen','PWD','Solo Parent','Women','Youth','Adult'] as $sec)
                        <option value="{{ $sec }}"
                            {{ old('sector', $client->sector) == $sec ? 'selected' : '' }}>
                            {{ $sec }}
                        </option>
                    @endforeach
                </select>

                <input type="number" name="household_size"
                    value="{{ old('household_size', $client->household_size) }}"
                    placeholder="Household Size" class="input">

            </div>
        </div>

        <!-- ================= CONTACT ================= -->
        <div class="card-box">
            <h2 class="section-title">Contact Information</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <input type="text" name="contact_number"
                    value="{{ old('contact_number', $client->contact_number) }}"
                    placeholder="Contact Number" class="input">

                <input type="email" name="email"
                    value="{{ old('email', $client->email) }}"
                    placeholder="Email" class="input">

                <input type="text" name="address"
                    value="{{ old('address', $client->address) }}"
                    placeholder="Full Address" class="input md:col-span-2">

            </div>
        </div>

        <!-- ================= FAMILY ================= -->
        <div class="card-box">
            <h2 class="section-title">Family / Household</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <input type="text" name="head_of_family"
                    value="{{ old('head_of_family', $client->head_of_family) }}"
                    placeholder="Head of Family" class="input">

                <input type="text" name="relationship"
                    value="{{ old('relationship', $client->relationship) }}"
                    placeholder="Relationship" class="input">

                <input type="text" name="family_income"
                    value="{{ old('family_income', $client->family_income) }}"
                    placeholder="Family Income" class="input">

            </div>
        </div>

        <!-- ================= SPECIAL ================= -->
        <div class="card-box">
            <h2 class="section-title">Special Categories</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_pwd"
                        {{ old('is_pwd', $client->is_pwd) ? 'checked' : '' }}>
                    PWD
                </label>

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_senior"
                        {{ old('is_senior', $client->is_senior) ? 'checked' : '' }}>
                    Senior Citizen
                </label>

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_pregnant"
                        {{ old('is_pregnant', $client->is_pregnant) ? 'checked' : '' }}>
                    Pregnant
                </label>

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_solo_parent"
                        {{ old('is_solo_parent', $client->is_solo_parent) ? 'checked' : '' }}>
                    Solo Parent
                </label>

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_4ps"
                        {{ old('is_4ps', $client->is_4ps) ? 'checked' : '' }}>
                    4Ps
                </label>

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_indigenous"
                        {{ old('is_indigenous', $client->is_indigenous) ? 'checked' : '' }}>
                    Indigenous
                </label>

            </div>

            <div class="mt-2 text-xs text-gray-500 bg-gray-50 p-2 rounded">
                Youth is automatically computed (age < 18).
            </div>
        </div>

        <!-- ================= CASE ================= -->
        <div class="card-box">
            <h2 class="section-title">Case / Assistance</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <select name="assistance_type" class="input">
                    <option value="">Assistance Type</option>
                    @foreach(['Financial','Medical','Burial','Educational','Livelihood'] as $type)
                        <option value="{{ $type }}"
                            {{ old('assistance_type', $client->assistance_type) == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>

                <textarea name="case_description"
                    class="input md:col-span-2"
                    rows="4"
                    placeholder="Case Description">{{ old('case_description', $client->case_description) }}</textarea>

            </div>
        </div>

        <!-- ACTIONS -->
        <div class="flex justify-end gap-3 pt-4 border-t">

            <a href="{{ route('clients.index') }}" class="btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn-primary">
                Update Client
            </button>

        </div>

    </form>
</div>

<style>
.card-box {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}
.section-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 12px;
    border-bottom: 2px solid #e5e7eb;
    padding-bottom: 5px;
}
.input {
    width: 100%;
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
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
.btn-secondary {
    background: #e5e7eb;
    padding: 10px 20px;
    border-radius: 8px;
}
</style>

</x-app-layout>