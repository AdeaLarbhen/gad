@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">

    {{-- BREADCRUMB --}}
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
        <a href="{{ route('scholarship-indigency.index') }}" class="hover:text-blue-700">Scholarship Indigency</a>
        <span>›</span>
        <span class="text-gray-800 font-semibold">New Encoding</span>
    </div>

    <div class="mb-5">
        <h1 class="text-2xl font-bold text-gray-800">New Indigency Assessment Encoding</h1>
        <p class="text-sm text-gray-500 mt-1">
            Annex Form G1 – IAS for Scholarship Program &nbsp;|&nbsp; MSWDO, Municipality of Bay
        </p>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <div class="font-semibold mb-1">Please fix the following errors:</div>
            <ul class="list-disc ml-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('scholarship-indigency.store') }}" class="space-y-5">
        @csrf

        @include('scholarship-indigency._fields', ['record' => null])

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('scholarship-indigency.index') }}"
               class="text-sm text-gray-500 hover:text-gray-800 underline">
                ← Back to Records
            </a>
            <button type="submit"
                    class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-8 py-3 rounded-lg transition text-sm">
                Save Assessment Record
            </button>
        </div>
    </form>

</div>
@endsection
