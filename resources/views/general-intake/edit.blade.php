@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit General Intake</h1>
            <p class="text-sm text-gray-500">Interview No. {{ $generalIntakeForm->intake_interview_no ?: '—' }}</p>
        </div>
        <a href="{{ route('general-intake.index') }}" class="btn-secondary">Back to Records</a>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('general-intake.update', $generalIntakeForm) }}" class="space-y-5">
        @csrf
        @method('PUT')

        @include('general-intake._fields', ['record' => $generalIntakeForm])

        <div class="flex justify-end gap-3">
            <a href="{{ route('general-intake.show', $generalIntakeForm) }}" class="btn-secondary" style="display:inline-flex;align-items:center;padding:10px 16px;text-decoration:none;">View printable</a>
            <button type="submit" class="btn-primary">Update General Intake Form</button>
        </div>
    </form>
</div>

<style>
.card-box { background:#fff; padding:16px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,.05); }
.section-title { font-size:1rem; font-weight:700; margin-bottom:10px; }
.input { width:100%; border:1px solid #d1d5db; border-radius:6px; padding:8px; font-size:13px; }
.th,.td { border:1px solid #d1d5db; padding:6px; vertical-align:top; }
.btn-primary { background:#2563eb; color:#fff; border:none; border-radius:8px; padding:10px 16px; cursor:pointer; }
.btn-secondary { background:#e5e7eb; color:#111827; border-radius:8px; font-size:14px; }
</style>
@endsection
