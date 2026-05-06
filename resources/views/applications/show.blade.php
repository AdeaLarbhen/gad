@extends('layouts.app')

@section('content')

<div class="p-6">

    <div class="bg-white p-6 rounded-xl shadow border">

        <h1 class="text-2xl font-bold text-gray-800">
            {{ $formTitle }}
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Fill out and manage this application form
        </p>

        <hr class="my-4">

        <!-- TEMP FORM UI (you will upgrade later) -->
        <form class="space-y-4">

            <div>
                <label class="text-sm font-semibold">Full Name</label>
                <input type="text" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="text-sm font-semibold">Address</label>
                <input type="text" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="text-sm font-semibold">Notes</label>
                <textarea class="w-full border rounded p-2"></textarea>
            </div>

            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded">
                Submit
            </button>

        </form>

    </div>

</div>

@endsection