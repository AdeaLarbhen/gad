<x-app-layout>

<div class="max-w-3xl mx-auto mt-6">

    <!-- ID CARD -->
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border">

        <!-- HEADER -->
        <div class="bg-blue-900 text-white p-5 text-center">
            <h1 class="text-lg font-bold">MSWD eGov Digital ID</h1>
            <p class="text-xs opacity-80">Official Client Record</p>
        </div>

        <!-- BODY -->
        <div class="p-6 flex gap-6 items-center">

            <!-- QR -->
            <div class="shrink-0 text-center">
                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(140)
                    ->generate(route('egov.client', $client->uuid)) !!}

                <p class="text-xs text-gray-500 mt-2">Scan Verification</p>
            </div>

            <!-- INFO -->
            <div class="flex-1">

                <h2 class="text-xl font-bold text-gray-800">
                    {{ $client->full_name }}
                </h2>

                <p class="text-sm text-gray-500">
                    {{ $client->gender }} | Age {{ $client->age }}
                </p>

                <div class="mt-3 space-y-1 text-sm">

                    <p><strong>Category:</strong> {{ $client->category ?? 'N/A' }}</p>
                    <p><strong>Contact:</strong> {{ $client->contact_number ?? 'N/A' }}</p>
                    <p><strong>Address:</strong> {{ $client->address ?? 'N/A' }}</p>

                </div>

                <!-- BADGES -->
                <div class="mt-4 flex gap-2 flex-wrap text-xs">

                    @if($client->is_pwd)
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded">PWD</span>
                    @endif

                    @if($client->is_pregnant)
                        <span class="bg-pink-100 text-pink-600 px-2 py-1 rounded">Pregnant</span>
                    @endif

                    @if($client->is_senior)
                        <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded">Senior</span>
                    @endif

                </div>

            </div>

        </div>

        <!-- FOOTER -->
        <div class="bg-gray-100 p-3 text-xs text-center text-gray-500">
            UUID: {{ $client->uuid }}
        </div>

    </div>

    <!-- PRINT BUTTON -->
    <div class="mt-4 text-center">

        <button onclick="window.print()"
            class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700">
            Print ID
        </button>

    </div>

</div>

</x-app-layout>