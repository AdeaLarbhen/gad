@extends('layouts.app')

@section('content')

    {{-- ================= GENERAL APPLICATION MODULE ================= --}}
    <div class="space-y-5">

        <!-- PAGE HEADER -->
        <div class="card-box border-l-4 border-blue-800">
            <div class="text-lg font-bold text-gray-800">
                General Application Form
            </div>
            <div class="text-sm text-gray-500">
                Fill out the required information below
            </div>
        </div>

        <!-- FORM CONTENT -->
        <div class="card-box">

            @include('clients.applications._template', [
                'formTitle' => 'General Application Form'
            ])

        </div>

    </div>

@endsection