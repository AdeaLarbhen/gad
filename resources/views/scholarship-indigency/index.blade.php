@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Scholarship Indigency Assessment Records</h1>
            <p class="text-sm text-gray-500">Annex Form G1 – IAS for Scholarship Program (MSWDO)</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 sm:items-center">
            <form method="GET" action="{{ route('scholarship-indigency.index') }}" class="flex flex-wrap gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search name, ref no., school..."
                       class="si-input-search">

                <select name="category" class="si-select">
                    <option value="">All Categories</option>
                    <option value="A" {{ request('category') === 'A' ? 'selected' : '' }}>Category A (High Priority)</option>
                    <option value="B" {{ request('category') === 'B' ? 'selected' : '' }}>Category B (Medium Priority)</option>
                    <option value="C" {{ request('category') === 'C' ? 'selected' : '' }}>Category C (Low Priority)</option>
                </select>

                <button type="submit" class="si-btn-primary">Search</button>

                @if(request('search') || request('category'))
                    <a href="{{ route('scholarship-indigency.index') }}" class="si-btn-secondary">Reset</a>
                @endif
            </form>

            <a href="{{ route('scholarship-indigency.create') }}" class="si-btn-primary text-center whitespace-nowrap">
                + New Encoding
            </a>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- STATS STRIP --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @php
            $allRecords = \App\Models\ScholarshipIndigencyForm::query();
            $totalAll   = (clone $allRecords)->count();
            $catA       = (clone $allRecords)->where('indigency_category', 'A')->count();
            $catB       = (clone $allRecords)->where('indigency_category', 'B')->count();
            $catC       = (clone $allRecords)->where('indigency_category', 'C')->count();
        @endphp
        <div class="si-stat-card border-blue-200 bg-blue-50">
            <div class="si-stat-num text-blue-700">{{ $totalAll }}</div>
            <div class="si-stat-label text-blue-600">Total Records</div>
        </div>
        <div class="si-stat-card border-green-200 bg-green-50">
            <div class="si-stat-num text-green-700">{{ $catA }}</div>
            <div class="si-stat-label text-green-600">Category A (High)</div>
        </div>
        <div class="si-stat-card border-yellow-200 bg-yellow-50">
            <div class="si-stat-num text-yellow-700">{{ $catB }}</div>
            <div class="si-stat-label text-yellow-600">Category B (Medium)</div>
        </div>
        <div class="si-stat-card border-red-200 bg-red-50">
            <div class="si-stat-num text-red-700">{{ $catC }}</div>
            <div class="si-stat-label text-red-600">Category C (Low)</div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="si-card overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Assessment Date</th>
                    <th class="p-3">Ref No.</th>
                    <th class="p-3">Applicant Name</th>
                    <th class="p-3">School / Course</th>
                    <th class="p-3">GWA</th>
                    <th class="p-3 text-center">Total Score</th>
                    <th class="p-3 text-center">Category</th>
                    <th class="p-3 text-center">Result</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($records as $record)
                @php
                    $catLetter = $record->indigency_category ?? '—';
                    $catBadgeClass = match($catLetter) {
                        'A' => 'si-badge-green',
                        'B' => 'si-badge-yellow',
                        'C' => 'si-badge-red',
                        default => 'si-badge-gray',
                    };
                    $resultBadgeClass = match($record->verifier_result ?? '') {
                        'priority'           => 'si-badge-green',
                        'further_validation' => 'si-badge-yellow',
                        'disqualified'       => 'si-badge-red',
                        default              => 'si-badge-gray',
                    };
                    $resultLabel = match($record->verifier_result ?? '') {
                        'priority'           => 'Priority',
                        'further_validation' => 'For Validation',
                        'disqualified'       => 'Disqualified',
                        default              => '—',
                    };
                    $displayName = trim(
                        ($record->applicant_surname ?? '') . ', ' .
                        ($record->applicant_given_name ?? '') . ' ' .
                        ($record->applicant_middle_name ?? '')
                    );
                    $displayName = trim($displayName, ', ');
                @endphp
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 text-gray-400 text-xs">{{ $records->firstItem() + $loop->index }}</td>
                    <td class="p-3">
                        {{ optional($record->assessment_date)->format('M d, Y') ?? '—' }}
                    </td>
                    <td class="p-3 font-mono text-xs text-gray-600">
                        {{ $record->reference_no ?: '—' }}
                    </td>
                    <td class="p-3">
                        <div class="font-semibold text-gray-800">{{ $displayName ?: '—' }}</div>
                        <div class="text-xs text-gray-500">{{ $record->applicant_mobile ?: 'No mobile' }}</div>
                    </td>
                    <td class="p-3">
                        <div class="text-gray-800">{{ $record->applicant_school ?: '—' }}</div>
                        <div class="text-xs text-gray-500">{{ $record->applicant_course ?: '' }}{{ $record->applicant_year_level ? ' · ' . $record->applicant_year_level : '' }}</div>
                    </td>
                    <td class="p-3 text-center font-semibold">{{ $record->applicant_gwa ?: '—' }}</td>
                    <td class="p-3 text-center">
                        <span class="font-bold text-lg {{ $catLetter === 'A' ? 'text-green-700' : ($catLetter === 'B' ? 'text-yellow-700' : 'text-red-700') }}">
                            {{ $record->total_score ?? '—' }}
                        </span>
                        <div class="text-xs text-gray-400">/ 23</div>
                    </td>
                    <td class="p-3 text-center">
                        @if($catLetter !== '—')
                            <span class="{{ $catBadgeClass }}">Cat. {{ $catLetter }}</span>
                        @else
                            <span class="si-badge-gray">—</span>
                        @endif
                    </td>
                    <td class="p-3 text-center">
                        <span class="{{ $resultBadgeClass }}">{{ $resultLabel }}</span>
                    </td>
                    <td class="p-3 text-center align-middle">
                        <div class="si-action-menu">
                            <button type="button"
                                    class="si-action-trigger"
                                    onclick="toggleSIActionMenu(event, {{ $record->id }})"
                                    aria-label="Open actions menu">
                                <span class="si-action-dots">&#8942;</span>
                            </button>
                            <div class="si-action-panel" id="si-action-{{ $record->id }}" role="menu">
                                <a href="{{ route('scholarship-indigency.show', $record) }}" role="menuitem">
                                    View / Print
                                </a>
                                <a href="{{ route('scholarship-indigency.edit', $record) }}" role="menuitem">
                                    Edit
                                </a>
                                <form method="POST"
                                      action="{{ route('scholarship-indigency.destroy', $record) }}"
                                      onsubmit="return confirm('Delete this record? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" role="menuitem" class="text-red-600">Delete</button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="p-8 text-center text-gray-400">
                        <div class="text-4xl mb-2">📋</div>
                        <div class="font-semibold">No records found.</div>
                        <div class="text-sm mt-1">
                            <a href="{{ route('scholarship-indigency.create') }}" class="text-blue-600 underline">Add the first encoding</a>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    {{ $records->links() }}

</div>

{{-- ===== STYLES ===== --}}
<style>
.si-card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.07);
}
.si-stat-card {
    border-radius: 10px;
    border: 1px solid;
    padding: 14px 16px;
}
.si-stat-num  { font-size: 1.6rem; font-weight: 800; line-height: 1; }
.si-stat-label { font-size: 0.75rem; font-weight: 600; margin-top: 4px; }

.si-input-search {
    padding: 9px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    min-width: 220px;
    font-size: 13px;
}
.si-select {
    padding: 9px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 13px;
    background: #fff;
}
.si-btn-primary {
    background: #1e3a8a;
    color: #fff;
    padding: 9px 16px;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    transition: background 0.2s;
}
.si-btn-primary:hover { background: #1e40af; }
.si-btn-secondary {
    background: #e5e7eb;
    color: #111827;
    padding: 9px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
}

/* Badges */
.si-badge-green  { background:#dcfce7; color:#166534; padding:3px 8px; border-radius:999px; font-size:11px; font-weight:600; }
.si-badge-yellow { background:#fef9c3; color:#854d0e; padding:3px 8px; border-radius:999px; font-size:11px; font-weight:600; }
.si-badge-red    { background:#fee2e2; color:#991b1b; padding:3px 8px; border-radius:999px; font-size:11px; font-weight:600; }
.si-badge-gray   { background:#f3f4f6; color:#374151; padding:3px 8px; border-radius:999px; font-size:11px; font-weight:600; }

/* Action menu */
.si-action-menu { position: relative; display: inline-flex; justify-content: center; }
.si-action-trigger {
    background: #f3f4f6;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 5px 10px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.si-action-trigger:hover { background: #e5e7eb; }
.si-action-dots { font-size: 18px; font-weight: 700; color: #374151; line-height: 1; }
.si-action-panel {
    display: none;
    position: absolute;
    right: 0;
    top: calc(100% + 6px);
    min-width: 160px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    border: 1px solid rgba(15,23,42,0.08);
    z-index: 50;
    overflow: hidden;
    text-align: left;
}
.si-action-panel.show { display: block; }
.si-action-panel a,
.si-action-panel button {
    display: block;
    width: 100%;
    padding: 10px 14px;
    font-size: 13px;
    color: #111827;
    text-decoration: none;
    background: #fff;
    border: none;
    cursor: pointer;
    text-align: left;
    border-bottom: 1px solid #f1f5f9;
}
.si-action-panel a:last-of-type,
.si-action-panel form:last-child button { border-bottom: none; }
.si-action-panel a:hover,
.si-action-panel button:hover { background: #f3f4f6; }
.si-action-panel form { margin: 0; }
</style>

{{-- ===== SCRIPTS ===== --}}
<script>
function toggleSIActionMenu(e, id) {
    e.stopPropagation();
    var panelId = 'si-action-' + id;
    document.querySelectorAll('.si-action-panel.show').forEach(function(p) {
        if (p.id !== panelId) p.classList.remove('show');
    });
    var panel = document.getElementById(panelId);
    if (panel) panel.classList.toggle('show');
}
document.addEventListener('click', function() {
    document.querySelectorAll('.si-action-panel.show').forEach(function(p) {
        p.classList.remove('show');
    });
});
document.querySelectorAll('.si-action-panel').forEach(function(p) {
    p.addEventListener('click', function(e) { e.stopPropagation(); });
});
</script>
@endsection
