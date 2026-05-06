@extends('layouts.app')

@section('content')

@include('clients.applications._template', [
    'formTitle' => 'Solo Parent Application Form'
])

@endsection