@extends('layouts.app')



@section('content')

<div class="max-w-7xl mx-auto">

    <div class="mb-4">

        <h1 class="text-2xl font-bold text-gray-800">General Intake Encoding</h1>

        <p class="text-sm text-gray-500">Encoded data will be used in the printable General Intake Form.</p>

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



    <form method="POST" action="{{ route('general-intake.store') }}" class="space-y-5">

        @csrf



        @include('general-intake._fields', ['record' => null])



        <div class="flex justify-end">

            <button class="btn-primary">Save General Intake Form</button>

        </div>

    </form>

</div>



<style>

.card-box { background:#fff; padding:16px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,.05); }

.section-title { font-size:1rem; font-weight:700; margin-bottom:10px; }

.input { width:100%; border:1px solid #d1d5db; border-radius:6px; padding:8px; font-size:13px; }

.th,.td { border:1px solid #d1d5db; padding:6px; vertical-align:top; }

.btn-primary { background:#2563eb; color:#fff; border:none; border-radius:8px; padding:10px 16px; }

</style>

@endsection

