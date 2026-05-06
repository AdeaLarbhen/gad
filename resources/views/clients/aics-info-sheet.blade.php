@extends('layouts.app')

@section('content')

    <!-- ================= AICS INFORMATION SHEET MODULE ================= -->
    <div class="space-y-5">

        <!-- PAGE HEADER -->
        <div class="card-box border-l-4 border-blue-800">
            <div class="text-lg font-bold text-gray-800">
                AICS Information Sheet Request
            </div>
            <div class="text-sm text-gray-500">
                Application Form Module
            </div>
        </div>

        <!-- MAIN FORM TEMPLATE -->
        <div class="card-box">

            @include('clients.applications._template', [
                'formTitle' => 'AICS Information Sheet Request'
            ])

        </div>

    </div>

@endsection