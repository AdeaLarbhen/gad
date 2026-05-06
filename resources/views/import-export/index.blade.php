<x-app-layout>

<div class="p-6 space-y-6">

    <!-- ================= HEADER ================= -->
    <div class="bg-white shadow-sm rounded-xl p-6 border">
        <h1 class="text-2xl font-bold text-gray-800">
            Import / Export Data
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Manage MSWD system records (Clients, Appointments, and other modules)
        </p>
    </div>

    <!-- ================= GRID ================= -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- ================= IMPORT ================= -->
        <div class="bg-white shadow-md rounded-xl border p-6">

            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                Import Data
            </h2>

            <form method="POST"
                  action="{{ route('import-export.import') }}"
                  enctype="multipart/form-data"
                  class="space-y-4">

                @csrf

                <!-- MODULE -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Select Module
                    </label>

                    <select name="category"
                        class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200"
                        required>

                        <option value="">-- Choose Module --</option>
                        <option value="clients">Clients (MSWD Profiles)</option>
                        <option value="appointments">Appointments</option>

                    </select>

                    <p class="text-xs text-gray-400 mt-1">
                        ⚠ Ensure file matches selected module structure
                    </p>
                </div>

                <!-- FILE -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Upload File
                    </label>

                    <input type="file"
                        name="file"
                        class="w-full border border-gray-300 rounded-lg p-2 bg-gray-50"
                        required>

                    <p class="text-xs text-gray-400 mt-1">
                        Supported formats: CSV, XLSX (Laravel Excel format)
                    </p>
                </div>

                <!-- WARNING -->
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 text-xs p-3 rounded-lg">
                    ⚠ Import may create or update records based on UUID/email matching.
                    Always export backup before importing.
                </div>

                <!-- BUTTON (SMALLER) -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
                        Import
                    </button>
                </div>

            </form>

        </div>

        <!-- ================= EXPORT ================= -->
        <div class="bg-white shadow-md rounded-xl border p-6">

            <h2 class="text-lg font-semibold text-gray-800 mb-2">
                Export Data
            </h2>

            <p class="text-sm text-gray-500 mb-5">
                Download system records for backup, reporting, or migration.
            </p>

            <div class="space-y-3">

                <!-- CLIENTS -->
                <a href="{{ route('import-export.export', 'clients') }}"
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">

                    Export Clients
                </a>

                <!-- APPOINTMENTS -->
                <a href="{{ route('import-export.export', 'appointments') }}"
                   class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">

                    Export Appointments
                </a>


            </div>

        </div>

    </div>

    <!-- ================= SYSTEM INFO ================= -->
    <div class="bg-white shadow-sm rounded-xl border p-6">

        <h2 class="text-lg font-semibold text-gray-800 mb-3">
            System Data Structure (Updated)
        </h2>

        <ul class="text-sm text-gray-600 space-y-2">

            <li>✔ Clients include computed age groups (Youth / Adult / Senior Citizen)</li>
            <li>✔ Flags supported: PWD, Solo Parent, Pregnant, 4Ps, Indigenous</li>
            <li>✔ Category field auto-generated (no duplication issues)</li>
            <li>✔ UUID-based safe import system</li>
            <li>✔ Appointments linked by date + title</li>

        </ul>

    </div>

</div>

</x-app-layout>