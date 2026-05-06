<x-app-layout>

@php
    $fullName = trim(($form->client_surname ?? '').', '.($form->client_given_name ?? '').' '.($form->client_middle_name ?? ''));
@endphp

<div class="max-w-3xl mx-auto mt-6">

    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border">

        <div class="bg-blue-900 text-white p-5 text-center">
            <h1 class="text-lg font-bold">MSWD eGov — General Intake</h1>
            <p class="text-xs opacity-80">Encoded intake record</p>
        </div>

        <div class="p-6 flex gap-6 items-start">

            <div class="shrink-0 text-center">
                @if($form->uuid)
                    <div class="flex justify-center">
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(140)
                            ->generate(route('egov.general-intake', $form->uuid)) !!}
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Scan verification</p>
                @else
                    <p class="text-xs text-red-500">No UUID</p>
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <h2 class="text-xl font-bold text-gray-800 break-words">
                    {{ $fullName ?: 'Client name not set' }}
                </h2>

                <p class="text-sm text-gray-500">
                    {{ $form->client_sex ?? '—' }} @if($form->client_age) | Age {{ $form->client_age }} @endif
                </p>

                <div class="mt-3 space-y-1 text-sm">
                    <p><strong>Interview date:</strong> {{ optional($form->date_of_interview)->format('M d, Y') ?? 'N/A' }}</p>
                    <p><strong>Interview no.:</strong> {{ $form->intake_interview_no ?? 'N/A' }}</p>
                    <p><strong>Mobile:</strong> {{ $form->client_mobile ?? 'N/A' }}</p>
                    <p><strong>Address:</strong> {{ $form->client_present_address ?? 'N/A' }}</p>
                </div>

                @if($form->category)
                    <div class="mt-4 flex gap-2 flex-wrap text-xs">
                        @foreach($form->category as $cat)
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $cat }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        <div class="bg-gray-100 p-3 text-xs text-center text-gray-500">
            UUID: {{ $form->uuid }}
        </div>

    </div>

    <div class="mt-4 text-center">
        <button type="button" onclick="window.print()"
            class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700">
            Print summary
        </button>
    </div>

</div>

</x-app-layout>
