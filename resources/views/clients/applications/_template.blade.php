{{-- ================= APPLICATION TEMPLATE (MSWD CLEAN VERSION) ================= --}}

<div class="card-box max-w-4xl mx-auto">

    <!-- FORM TITLE -->
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold text-gray-800">
            {{ $formTitle ?? 'Application Form' }}
        </h1>
        <p class="text-sm text-gray-500">
            Please fill out all required information carefully.
        </p>
    </div>

    <hr class="mb-6">

    <!-- FORM -->
    <form method="POST" action="#" class="flex flex-col gap-4">

        @csrf

        <!-- FULL NAME -->
        <input type="text"
               name="full_name"
               placeholder="Full Name"
               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:outline-none">

        <!-- ADDRESS -->
        <input type="text"
               name="address"
               placeholder="Address"
               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:outline-none">

        <!-- NOTES -->
        <textarea name="notes"
                  rows="4"
                  placeholder="Notes"
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-800 focus:outline-none"></textarea>

        <!-- ACTION BUTTON -->
        <div class="flex justify-end pt-2">

            <button type="submit"
                    class="bg-blue-800 hover:bg-blue-900 text-white text-sm px-5 py-2 rounded-lg transition">
                Submit Application
            </button>

        </div>

    </form>

</div>