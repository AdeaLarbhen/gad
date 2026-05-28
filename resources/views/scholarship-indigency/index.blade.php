@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="text-3xl font-bold text-gray-800">Scholarship Indigency Records</h1>
        <p class="text-sm text-gray-500 mt-1">
            Annex Form G1 indigency assessment records and printable forms.
        </p>
    </div>

    <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <form method="GET"
                  action="{{ route('scholarship-indigency.index') }}"
                  class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search name, assessor, category..."
                       class="flex-1 sm:w-[320px] rounded-2xl border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition">

                <button type="submit"
                        class="rounded-2xl bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 text-sm font-semibold transition">
                    Search
                </button>

                @if(request('search'))
                    <a href="{{ route('scholarship-indigency.index') }}"
                       class="rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-3 text-sm font-semibold transition flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </form>

            @if(auth()->user()?->canAccess('scholarship-indigency', 'create'))
                <a href="{{ route('scholarship-indigency.create') }}"
                   class="rounded-2xl bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 text-sm font-semibold shadow-sm transition whitespace-nowrap">
                    + New Scholarship Indigency
                </a>
            @endif

        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr class="text-gray-600">
                        <th class="px-6 py-5 text-left font-semibold">Application Date</th>
                        <th class="px-6 py-5 text-left font-semibold">Name</th>
                        <th class="px-6 py-5 text-left font-semibold">Assessor</th>
                        <th class="px-6 py-5 text-left font-semibold">Total Score</th>
                        <th class="px-6 py-5 text-left font-semibold">Category</th>
                        <th class="px-6 py-5 text-center font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                @forelse($records as $record)
                    @php
                        $displayName = trim(
                            ($record->applicant_surname ?? '') . ', ' .
                            ($record->applicant_given_name ?? '') . ' ' .
                            ($record->applicant_middle_name ?? '')
                        );
                    @endphp
                    <tr class="hover:bg-blue-50/40 transition">
                        <td class="px-6 py-5 text-gray-600">
                            {{ optional($record->application_date)->format('M d, Y') ?? '—' }}
                        </td>

                        <td class="px-6 py-5">
                            <div class="font-semibold text-gray-800">{{ $displayName ?: '(No name)' }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $record->applicant_mobile ?: 'No contact' }}</div>
                        </td>

                        <td class="px-6 py-5 text-gray-700">
                            {{ $record->assessor_name ?: '—' }}
                        </td>

                        <td class="px-6 py-5 text-gray-700">
                            {{ $record->total_score ?: '—' }}
                        </td>

                        <td class="px-6 py-5 text-gray-700">
                            {{ $record->priority_category ?: '—' }}
                        </td>

                        <td class="px-6 py-5 text-center">
                            <div class="relative inline-block">
                                <button type="button"
                                        onclick="toggleScholarshipIndigencyActionMenu(event, '{{ $record->id }}')"
                                        class="h-9 w-9 flex items-center justify-center rounded-xl border border-gray-200 bg-gray-50 hover:bg-gray-100 transition">
                                    ⋮
                                </button>

                                <div class="intake-action-panel"
                                     id="scholarship-indigency-action-{{ $record->id }}">

                                    <a href="{{ route('scholarship-indigency.show', $record) }}">
                                        View / Print
                                    </a>

                                    @if(auth()->user()?->canAccess('scholarship-indigency', 'edit'))
                                        <a href="{{ route('scholarship-indigency.edit', $record) }}">
                                            Edit
                                        </a>
                                    @endif

                                    @if(auth()->user()?->canAccess('scholarship-indigency', 'delete'))
                                        <form method="POST"
                                              action="{{ route('scholarship-indigency.destroy', $record) }}"
                                              onsubmit="return confirm('Delete this record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                            No Scholarship Indigency records found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($records->hasPages())
        <div class="flex justify-center">
            {{ $records->links() }}
        </div>
    @endif

</div>

<style>
.intake-action-panel{
    position:absolute;
    right:0;
    top:calc(100% + 8px);
    min-width:200px;
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:18px;
    box-shadow:0 18px 45px rgba(0,0,0,.12);
    overflow:hidden;
    opacity:0;
    transform:translateY(8px);
    visibility:hidden;
    transition:.2s ease;
    z-index:50;
}
.intake-action-panel.show{
    opacity:1;
    transform:translateY(0);
    visibility:visible;
}
.intake-action-panel a,
.intake-action-panel button{
    display:block;
    width:100%;
    padding:12px 14px;
    font-size:13px;
    text-align:left;
    background:#fff;
    border:none;
    cursor:pointer;
    color:#374151;
    transition:.2s;
    border-bottom:1px solid #f3f4f6;
}
.intake-action-panel a:last-child,
.intake-action-panel button:last-child{
    border-bottom:none;
}
.intake-action-panel a:hover,
.intake-action-panel button:hover{
    background:#f9fafb;
    color:#111827;
}
</style>

<script>
function toggleScholarshipIndigencyActionMenu(event, id){
    event.stopPropagation();

    document.querySelectorAll('.intake-action-panel.show')
        .forEach(p => {
            if(p.id !== 'scholarship-indigency-action-' + id){
                p.classList.remove('show');
            }
        });

    const panel = document.getElementById('scholarship-indigency-action-' + id);
    if(panel){
        panel.classList.toggle('show');
    }
}

document.addEventListener('click', function(){
    document.querySelectorAll('.intake-action-panel.show')
        .forEach(p => p.classList.remove('show'));
});
</script>

@endsection
