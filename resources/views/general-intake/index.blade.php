@extends('layouts.app')



@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div>

            <h1 class="text-2xl font-bold text-gray-800">General Intake Form Records</h1>

            <p class="text-sm text-gray-500">MSWD General Intake directory (QR verification)</p>

        </div>



        <div class="flex flex-col sm:flex-row gap-2 sm:items-center">

            <form method="GET" action="{{ route('general-intake.index') }}" class="flex flex-wrap gap-2">

                <input type="text"

                       name="search"

                       value="{{ request('search') }}"

                       placeholder="Search name, interview no., mobile..."

                       class="input-search">

                <button type="submit" class="btn-primary">Search</button>

                @if(request('search'))

                    <a href="{{ route('general-intake.index') }}" class="btn-secondary">Reset</a>

                @endif

            </form>

            <a href="{{ route('general-intake.create') }}" class="btn-primary text-center">+ New General Intake Encoding</a>

        </div>

    </div>



    @if(session('success'))

        <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700">

            {{ session('success') }}

        </div>

    @endif



    <div class="card-box overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100 text-left">

                <tr>

                    <th class="p-3">Interview Date</th>

                    <th class="p-3">Interview No</th>

                    <th class="p-3">Client Name</th>

                    <th class="p-3">Sex</th>

                    <th class="p-3">Age</th>

                    <th class="p-3 text-center">Tags</th>

                    <th class="p-3 text-center">QR</th>

                    <th class="p-3 text-center">Actions</th>

                </tr>

            </thead>

            <tbody>

            @forelse($forms as $form)

                @php

                    $displayName = trim(($form->client_surname ?? '').', '.($form->client_given_name ?? '').' '.($form->client_middle_name ?? ''));

                @endphp

                <tr class="border-t hover:bg-gray-50">

                    <td class="p-3">{{ optional($form->date_of_interview)->format('M d, Y') ?? '-' }}</td>

                    <td class="p-3">{{ $form->intake_interview_no ?: '-' }}</td>

                    <td class="p-3 font-semibold text-gray-800">

                        {{ $displayName ?: '-' }}

                        <div class="text-xs text-gray-500">

                            {{ $form->client_mobile ?: 'No mobile' }}

                        </div>

                    </td>

                    <td class="p-3">{{ $form->client_sex ?? 'N/A' }}</td>

                    <td class="p-3">{{ $form->client_age ?? 'N/A' }}</td>

                    <td class="p-3 text-center space-x-1">

                        @foreach($form->category ?? [] as $tag)

                            <span class="badge-blue">{{ $tag }}</span>

                        @endforeach

                        @foreach($form->supporting_info ?? [] as $tag)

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

                    <td class="p-3 text-center align-middle">

                        @if($form->uuid)

                            <div class="flex justify-center">

                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(70)

                                    ->generate(route('egov.general-intake', $form->uuid)) !!}

                            </div>

                        @else

                            <span class="text-red-500 text-xs">No UUID</span>

                        @endif

                    </td>

                    <td class="p-3 text-center align-middle">

                        <div class="intake-action-menu">

                            <button type="button"

                                    class="intake-action-trigger"

                                    onclick="toggleIntakeActionMenu(event, {{ $form->id }})"

                                    aria-expanded="false"

                                    aria-haspopup="true"

                                    aria-label="Open actions menu">

                                <img src="{{ asset('images/menu-actions.png') }}" alt="" class="intake-action-icon" width="22" height="22" onerror="this.style.display='none';var s=this.nextElementSibling;if(s)s.style.display='inline-flex';">

                                <span class="intake-action-fallback" aria-hidden="true">&#8942;</span>

                            </button>

                            <div class="intake-action-panel" id="intake-action-{{ $form->id }}" role="menu">

                                <a href="{{ route('general-intake.show', $form) }}" role="menuitem">View / Print form</a>

                                <a href="{{ route('general-intake.edit', $form) }}" role="menuitem">Edit</a>

                                <form method="POST" action="{{ route('general-intake.destroy', $form) }}" onsubmit="return confirm('Delete this general intake record?');">

                                    @csrf

                                    @method('DELETE')

                                    <button type="submit" role="menuitem">Delete</button>

                                </form>

                            </div>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="p-6 text-center text-gray-500">No records yet.</td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>



    {{ $forms->links() }}

</div>



<style>

.card-box { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

.input-search {

    padding: 10px;

    border: 1px solid #d1d5db;

    border-radius: 8px;

    min-width: 220px;

}

.btn-primary {

    background: #2563eb;

    color: white;

    padding: 10px 14px;

    border-radius: 8px;

    text-decoration: none;

    border: none;

    cursor: pointer;

    font-size: 14px;

}

.btn-secondary {

    background: #e5e7eb;

    color: #111827;

    padding: 10px 14px;

    border-radius: 8px;

    text-decoration: none;

    font-size: 14px;

}

.intake-action-menu { position: relative; display: inline-flex; justify-content: center; }

.intake-action-trigger {

    background: #f3f4f6;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

    padding: 6px 8px;

    cursor: pointer;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    line-height: 0;

}

.intake-action-trigger:hover { background: #e5e7eb; }

.intake-action-icon { display: block; object-fit: contain; }
.intake-action-fallback {
    display: none;
    width: 22px;
    height: 22px;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    line-height: 1;
    color: #374151;
    font-weight: 700;
}

.intake-action-panel {

    display: none;

    position: absolute;

    right: 0;

    top: calc(100% + 6px);

    min-width: 180px;

    background: #fff;

    border-radius: 8px;

    box-shadow: 0 10px 25px rgba(0,0,0,0.15);

    border: 1px solid rgba(15, 23, 42, 0.08);

    z-index: 50;

    overflow: hidden;

    text-align: left;

}

.intake-action-panel.show { display: block; }

.intake-action-panel a,

.intake-action-panel button {

    display: block;

    width: 100%;

    padding: 10px 12px;

    font-size: 13px;

    color: #111827;

    text-decoration: none;

    background: #fff;

    border: none;

    cursor: pointer;

    text-align: left;

    border-bottom: 1px solid #f1f5f9;

}

.intake-action-panel a:last-of-type,

.intake-action-panel form:last-child button {

    border-bottom: none;

}

.intake-action-panel a:hover,

.intake-action-panel button:hover { background: #f3f4f6; }

.intake-action-panel form { margin: 0; }

.badge-blue { background:#dbeafe; color:#1d4ed8; padding:2px 6px; border-radius:999px; font-size:11px; }

.badge-green { background:#dcfce7; color:#166534; padding:2px 6px; border-radius:999px; font-size:11px; }

.badge-purple { background:#ede9fe; color:#6d28d9; padding:2px 6px; border-radius:999px; font-size:11px; }

.badge-yellow { background:#fef9c3; color:#854d0e; padding:2px 6px; border-radius:999px; font-size:11px; }

.badge-gray { background:#f3f4f6; color:#374151; padding:2px 6px; border-radius:999px; font-size:11px; }

</style>



<script>

function toggleIntakeActionMenu(e, id) {

    e.stopPropagation();

    var panelId = 'intake-action-' + id;

    document.querySelectorAll('.intake-action-panel.show').forEach(function (p) {

        if (p.id !== panelId) p.classList.remove('show');

    });

    var panel = document.getElementById(panelId);

    if (panel) panel.classList.toggle('show');

}

document.addEventListener('click', function () {

    document.querySelectorAll('.intake-action-panel.show').forEach(function (p) {

        p.classList.remove('show');

    });

});

document.querySelectorAll('.intake-action-panel').forEach(function (p) {

    p.addEventListener('click', function (e) { e.stopPropagation(); });

});

</script>

@endsection

