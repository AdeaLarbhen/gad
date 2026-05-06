<x-app-layout>

<div class="max-w-6xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="bg-white shadow rounded-xl p-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                {{ $client->full_name }}
            </h1>
            <p class="text-sm text-gray-500">
                Client Profile Overview
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('clients.edit', $client->id) }}"
               class="btn-secondary">Edit</a>

            <button onclick="window.print()"
               class="btn-primary">Print</button>
        </div>
    </div>

    <!-- BADGES -->
    <div class="flex flex-wrap gap-2">
        @if($client->is_pwd)
            <span class="badge bg-blue-100 text-blue-700">PWD</span>
        @endif
        @if($client->is_senior)
            <span class="badge bg-green-100 text-green-700">Senior Citizen</span>
        @endif
        @if($client->is_pregnant)
            <span class="badge bg-pink-100 text-pink-700">Pregnant</span>
        @endif
        @if($client->is_solo_parent)
            <span class="badge bg-purple-100 text-purple-700">Solo Parent</span>
        @endif
        @if($client->is_4ps)
            <span class="badge bg-yellow-100 text-yellow-700">4Ps</span>
        @endif
    </div>

    <!-- PERSONAL -->
    <div class="card-box">
        <h2 class="section-title">Personal Information</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div><strong>Full Name:</strong><br>{{ $client->full_name }}</div>
            <div><strong>Birthdate:</strong><br>{{ $client->birthdate }}</div>
            <div><strong>Gender:</strong><br>{{ $client->gender }}</div>

            <div><strong>Civil Status:</strong><br>{{ $client->civil_status }}</div>
            <div><strong>Religion:</strong><br>{{ $client->religion }}</div>
            <div><strong>Nationality:</strong><br>{{ $client->nationality }}</div>

        </div>
    </div>

    <!-- DEMOGRAPHICS -->
    <div class="card-box">
        <h2 class="section-title">Demographic Details</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div><strong>Occupation:</strong><br>{{ $client->occupation }}</div>
            <div><strong>Monthly Income:</strong><br>{{ $client->monthly_income }}</div>
            <div><strong>Education:</strong><br>{{ $client->education }}</div>

            <div><strong>Employment Status:</strong><br>{{ $client->employment_status }}</div>
            <div><strong>Sector:</strong><br>{{ $client->sector }}</div>
            <div><strong>Household Size:</strong><br>{{ $client->household_size }}</div>

        </div>
    </div>

    <!-- CONTACT -->
    <div class="card-box">
        <h2 class="section-title">Contact Information</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div><strong>Contact Number:</strong><br>{{ $client->contact_number }}</div>
            <div><strong>Email:</strong><br>{{ $client->email }}</div>
            <div class="md:col-span-2">
                <strong>Address:</strong><br>{{ $client->address }}
            </div>

        </div>
    </div>

    <!-- FAMILY -->
    <div class="card-box">
        <h2 class="section-title">Family / Household</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div><strong>Head of Family:</strong><br>{{ $client->head_of_family }}</div>
            <div><strong>Relationship:</strong><br>{{ $client->relationship }}</div>
            <div><strong>Family Income:</strong><br>{{ $client->family_income }}</div>

        </div>
    </div>

    <!-- CASE -->
    <div class="card-box">
        <h2 class="section-title">Case / Assistance Details</h2>

        <div class="space-y-3">

            <div><strong>Assistance Type:</strong><br>{{ $client->assistance_type }}</div>

            <div>
                <strong>Case Description:</strong>
                <div class="mt-1 p-3 bg-gray-50 rounded">
                    {{ $client->case_description }}
                </div>
            </div>

        </div>
    </div>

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

.badge {
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
}

.btn-primary {
    background: #2563eb;
    color: #fff;
    padding: 8px 16px;
    border-radius: 8px;
}

.btn-primary:hover {
    background: #1e40af;
}

.btn-secondary {
    background: #e5e7eb;
    padding: 8px 16px;
    border-radius: 8px;
}

.btn-secondary:hover {
    background: #d1d5db;
}

/* PRINT CLEANUP */
@media print {
    .btn-primary, .btn-secondary {
        display: none;
    }
}
</style>

</x-app-layout>