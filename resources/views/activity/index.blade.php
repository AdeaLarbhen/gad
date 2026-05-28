@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white p-6 rounded-xl shadow border">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">System Transactions & Activity</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Quick overview of module categories (general vs specific) and shortcuts.
                </p>
            </div>
        </div>

        <hr class="my-5">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 mb-3">General Module Categories</h2>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm border border-blue-100">Dashboard</span>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm border border-blue-100">Clients</span>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm border border-blue-100">Forms</span>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm border border-blue-100">Applications</span>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm border border-blue-100">Appointments</span>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm border border-blue-100">Import / Export</span>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm border border-blue-100">User Management</span>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm border border-blue-100">Settings</span>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm border border-blue-100">Profile</span>
                </div>

                <div class="mt-5 text-sm text-gray-600">
                    For “transactions/activity”, you can later connect audit logging per action (create/update/delete).
                </div>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-800 mb-3">Specific Application Modules</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @php
                        $modules = [
                            ['slug' => 'general-intake', 'label' => 'General Intake'],
                            ['slug' => 'indigency-scorecard', 'label' => 'Indigency Scorecard'],
                            ['slug' => 'scholarship-application', 'label' => 'Scholarship Application'],
                            ['slug' => 'scholarship-indigency', 'label' => 'Scholarship Indigency'],
                            ['slug' => 'pwd-cash-gift', 'label' => 'PWD Cash Gift'],
                            ['slug' => 'aics-info-sheet', 'label' => 'AICS Info Sheet'],
                            ['slug' => 'ineligibility-certificate', 'label' => 'Ineligibility Certificate'],
                            ['slug' => 'pwd-registry', 'label' => 'PWD Registry'],
                            ['slug' => 'identification-registration', 'label' => 'Identification / Registration'],
                            ['slug' => 'solo-parent-annex-b', 'label' => 'Solo Parent Annex B'],
                            ['slug' => 'solo-parent-application', 'label' => 'Solo Parent Application'],
                            ['slug' => 'application-form', 'label' => 'Application Form'],
                        ];
                    @endphp

                    @foreach($modules as $m)
                        <a href="{{ $m['slug'] === 'general-intake' ? route('general-intake.index') : ($m['slug'] === 'scholarship-indigency' ? route('scholarship-indigency.index') : route('applications.show', $m['slug'])) }}"
                           class="block border rounded-xl p-3 hover:border-blue-300 hover:bg-blue-50 transition">
                            <div class="text-sm font-semibold text-gray-800">{{ $m['label'] }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $m['slug'] === 'general-intake' ? 'Open intake records' : 'Open printable form' }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-6 border rounded-xl p-4 bg-gray-50">
            <h3 class="font-semibold text-gray-800">Activity Log</h3>
            <p class="text-sm text-gray-600 mt-1">
                No transaction logs are connected yet. Next step is to add audit logging (models/events) and display it here.
            </p>
        </div>
    </div>
</div>
@endsection

