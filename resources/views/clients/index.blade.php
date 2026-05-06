<x-app-layout>

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">All Records</h1>
            <p class="text-sm text-gray-500">MSWD registered clients table (central directory)</p>
        </div>

        <!-- SEARCH -->
        <form method="GET" action="{{ route('clients.index') }}" class="flex gap-2">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search name, sector, assistance, interview no…"
                   class="input">

            <button class="btn-primary">Search</button>

            @if(request('search'))
                <a href="{{ route('clients.index') }}" class="btn-secondary">Reset</a>
            @endif

        </form>

    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE -->
<div class="card-box overflow-x-auto">

    <table class="w-full text-sm">

        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="p-3">Source</th>
                <th class="p-3">Name</th>
                <th class="p-3">Gender</th>
                <th class="p-3">Age</th>
                <th class="p-3">Sector</th>
                <th class="p-3">Assistance</th>
                <th class="p-3 text-center">Tags</th>
                <th class="p-3 text-center">QR</th>
                <th class="p-3 text-center">Actions</th>
            </tr>
        </thead>

        <tbody>

        @forelse($records as $item)

            {{-- ================= CLIENT ================= --}}
            @if($item['kind'] === 'client')
                @php $client = $item['client']; @endphp

                <tr class="border-t hover:bg-gray-50">

                    <td class="p-3">
                        <span class="badge-source-client">MSWD Client</span>
                    </td>

                    <td class="p-3 font-semibold text-gray-800">
                        {{ $client->full_name }}
                        <div class="text-xs text-gray-500">
                            {{ $client->contact_number ?? 'No contact' }}
                        </div>
                    </td>

                    <td class="p-3">{{ $client->gender ?? 'N/A' }}</td>
                    <td class="p-3">{{ $client->age ?? 'N/A' }}</td>
                    <td class="p-3">{{ $client->sector ?? 'N/A' }}</td>
                    <td class="p-3">{{ $client->assistance_type ?? 'None' }}</td>

                    <td class="p-3 text-center space-x-1">
                        @foreach($client->tags ?? [] as $tag)
                            @if($tag === 'PWD')
                                <span class="badge-blue">PWD</span>
                            @elseif($tag === 'Senior' || $tag === 'Senior Citizen')
                                <span class="badge-green">Senior</span>
                            @elseif($tag === 'Pregnant')
                                <span class="badge-pink">Pregnant</span>
                            @elseif($tag === 'Solo Parent')
                                <span class="badge-purple">Solo Parent</span>
                            @elseif($tag === '4Ps')
                                <span class="badge-yellow">4Ps</span>
                            @elseif($tag === 'Indigenous')
                                <span class="badge-gray">Indigenous</span>
                            @elseif($tag === 'Child')
                                <span class="badge-indigo">Child</span>
                            @elseif($tag === 'Adult')
                                <span class="badge-blue">Adult</span>
                            @elseif($tag === 'Youth')
                                <span class="badge-purple">Youth</span>
                            @endif
                        @endforeach
                    </td>

                    <td class="p-3 text-center">
                        @if($client->uuid)
                            <div class="flex justify-center">
                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(70)
                                    ->generate(url('/egov/client/' . $client->uuid)) !!}
                            </div>
                        @else
                            <span class="text-red-500 text-xs">No UUID</span>
                        @endif
                    </td>

                    <td class="p-3">
                        <div class="flex justify-center gap-2 flex-wrap">
                            <a href="{{ route('clients.show', $client->id) }}" class="btn-view">View</a>
                            <a href="{{ route('clients.edit', $client->id) }}" class="btn-edit">Edit</a>
                            <form method="POST"
                                  action="{{ route('clients.destroy', $client->id) }}"
                                  onsubmit="return confirm('Delete this client?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-delete">Delete</button>
                            </form>
                        </div>
                    </td>

                </tr>

            {{-- ================= INTAKE ================= --}}
            @else
                @php
                    $intake = $item['intake'];
                    $name = trim(($intake->client_surname ?? '').', '.($intake->client_given_name ?? '').' '.($intake->client_middle_name ?? ''));
                    $sectorDisplay = $intake->category ? implode(', ', array_slice($intake->category, 0, 2)) : '—';
                    if ($intake->category && count($intake->category) > 2) {
                        $sectorDisplay .= '…';
                    }
                @endphp

                <tr class="border-t hover:bg-gray-50">

                    <td class="p-3">
                        <span class="badge-source-intake">General Intake</span>
                    </td>

                    <td class="p-3 font-semibold text-gray-800">
                        {{ $name ?: '—' }}
                        <div class="text-xs text-gray-500">
                            {{ $intake->client_mobile ?: 'No mobile' }}
                        </div>
                    </td>

                    <td class="p-3">{{ $intake->client_sex ?? 'N/A' }}</td>
                    <td class="p-3">{{ $intake->client_age ?? 'N/A' }}</td>

                    <td class="p-3">{{ $sectorDisplay }}</td>

                    <td class="p-3">
                        {{ $intake->intake_interview_no ? 'Interview '.$intake->intake_interview_no : '—' }}
                    </td>

                    <td class="p-3 text-center space-x-1">
                        @foreach($intake->category ?? [] as $tag)
                            <span class="badge-blue">{{ $tag }}</span>
                        @endforeach

                        @foreach($intake->supporting_info ?? [] as $tag)
                            @if($tag === 'PWD')
                                <span class="badge-blue">PWD</span>
                            @elseif($tag === 'Senior Citizen')
                                <span class="badge-green">Senior</span>
                            @elseif($tag === 'Solo Parent')
                                <span class="badge-purple">Solo Parent</span>
                            @elseif($tag === '4Ps Beneficiary')
                                <span class="badge-yellow">4Ps</span>
                            @else
                                <span class="badge-gray">{{ $tag }}</span>
                            @endif
                        @endforeach
                    </td>

                    <td class="p-3 text-center">
                        @if($intake->uuid)
                            <div class="flex justify-center">
                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(70)
                                    ->generate(route('egov.general-intake', $intake->uuid)) !!}
                            </div>
                        @else
                            <span class="text-red-500 text-xs">No UUID</span>
                        @endif
                    </td>

                    <td class="p-3">
                        <div class="flex justify-center gap-2 flex-wrap">
                            <a href="{{ route('general-intake.show', $intake) }}" class="btn-view">View</a>
                            <a href="{{ route('general-intake.edit', $intake) }}" class="btn-edit">Edit</a>
                            <form method="POST"
                                  action="{{ route('general-intake.destroy', $intake) }}"
                                  onsubmit="return confirm('Delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-delete">Delete</button>
                            </form>
                        </div>
                    </td>

                </tr>

            @endif

        @empty

            <tr>
                <td colspan="9" class="text-center p-6 text-gray-400">
                    No records found
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

{{-- ================= ADVANCED PAGINATION ================= --}}
<div class="flex flex-col md:flex-row justify-between items-center gap-4 mt-6">

    <!-- INFO -->
    <div class="text-sm text-gray-600">
        Showing
        <span class="font-semibold text-gray-900">{{ $records->firstItem() ?? 0 }}</span>
        to
        <span class="font-semibold text-gray-900">{{ $records->lastItem() ?? 0 }}</span>
        of
        <span class="font-semibold text-gray-900">{{ $records->total() }}</span>
        results
    </div>

    <!-- PAGINATION -->
    <div class="flex items-center gap-1">

        {{-- PREV --}}
        @if ($records->onFirstPage())
            <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 border rounded-lg cursor-not-allowed">←</span>
        @else
            <a href="{{ $records->previousPageUrl() }}"
               class="px-3 py-2 text-sm bg-white border rounded-lg hover:bg-gray-100">←</a>
        @endif

        {{-- PAGES --}}
        @for ($i = max(1, $records->currentPage() - 1); $i <= min($records->lastPage(), $records->currentPage() + 1); $i++)
            @if ($i == $records->currentPage())
                <span class="px-3 py-2 text-sm text-white bg-blue-600 rounded-lg">{{ $i }}</span>
            @else
                <a href="{{ $records->url($i) }}"
                   class="px-3 py-2 text-sm border rounded-lg hover:bg-gray-100">{{ $i }}</a>
            @endif
        @endfor

        {{-- NEXT --}}
        @if ($records->hasMorePages())
            <a href="{{ $records->nextPageUrl() }}"
               class="px-3 py-2 text-sm bg-white border rounded-lg hover:bg-gray-100">→</a>
        @else
            <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 border rounded-lg cursor-not-allowed">→</span>
        @endif

    </div>

</div>

<!-- STYLES -->
<style>

.card-box {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.input {
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    width: 250px;
}

.btn-primary {
    background: #2563eb;
    color: white;
    padding: 10px 14px;
    border-radius: 8px;
}

.btn-secondary {
    background: #e5e7eb;
    padding: 10px 14px;
    border-radius: 8px;
    text-decoration: none;
}

.btn-view {
    background: #3b82f6;
    color: white;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
}

.btn-edit {
    background: #f59e0b;
    color: white;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
}

.btn-delete {
    background: #ef4444;
    color: white;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    border: none;
    cursor: pointer;
}

.badge-source-client {
    display: inline-block;
    background: #dbeafe;
    color: #1e40af;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 999px;
}
.badge-source-intake {
    display: inline-block;
    background: #d1fae5;
    color: #065f46;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 999px;
}

/* TAG COLORS */
.badge-blue { background:#dbeafe; color:#1d4ed8; padding:2px 6px; border-radius:999px; font-size:11px; }
.badge-green { background:#dcfce7; color:#166534; padding:2px 6px; border-radius:999px; font-size:11px; }
.badge-pink { background:#fce7f3; color:#be185d; padding:2px 6px; border-radius:999px; font-size:11px; }
.badge-purple { background:#ede9fe; color:#6d28d9; padding:2px 6px; border-radius:999px; font-size:11px; }
.badge-yellow { background:#fef9c3; color:#854d0e; padding:2px 6px; border-radius:999px; font-size:11px; }
.badge-gray { background:#f3f4f6; color:#374151; padding:2px 6px; border-radius:999px; font-size:11px; }
.badge-indigo { background:#e0e7ff; color:#3730a3; padding:2px 6px; border-radius:999px; font-size:11px; }

</style>

</x-app-layout>
