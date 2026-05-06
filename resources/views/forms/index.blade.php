@extends('layouts.app')

@section('content')

<div class="p-6 space-y-6 max-w-7xl mx-auto">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-5 rounded-xl shadow-sm border">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Forms management</h1>
            <p class="text-sm text-gray-500 mt-1">
                Upload printable form files (PDF, Word, images). View or download from the table below.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- UPLOAD -->
    <div class="bg-white p-6 rounded-xl shadow-sm border">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Upload printable form</h2>

        <form method="POST" action="{{ route('forms.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Display title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required maxlength="255"
                           placeholder="e.g. AICS request template"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="form_file" class="block text-sm font-medium text-gray-700 mb-1">File <span class="text-red-500">*</span></label>
                    <input type="file" name="form_file" id="form_file" required accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.gif,.webp"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                    <p class="text-xs text-gray-500 mt-1">PDF, DOC/DOCX, or image — max 20&nbsp;MB</p>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description <span class="text-gray-400">(optional)</span></label>
                <textarea name="description" id="description" rows="2" maxlength="1000" placeholder="Short note for staff…"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-semibold shadow-sm">
                    Upload form
                </button>
            </div>
        </form>
    </div>

    <!-- SEARCH -->
    <div class="bg-white p-4 rounded-xl shadow-sm border">
        <form method="GET" action="{{ route('forms.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, description, or file name…"
                   class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <div class="flex gap-2">
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-6 py-2 rounded-lg text-sm font-medium">Search</button>
                @if(request('search'))
                    <a href="{{ route('forms.index') }}" class="border border-gray-300 text-gray-700 px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-50">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Original file</th>
                        <th class="px-4 py-3">Size</th>
                        <th class="px-4 py-3">Uploaded</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($forms as $form)
                        @php
                            $bytes = $form->size_bytes ?? 0;
                            if ($bytes >= 1048576) {
                                $sizeLabel = number_format($bytes / 1048576, 1).' MB';
                            } elseif ($bytes >= 1024) {
                                $sizeLabel = number_format($bytes / 1024, 1).' KB';
                            } else {
                                $sizeLabel = $bytes.' B';
                            }
                        @endphp
                        <tr class="border-t border-gray-100 hover:bg-gray-50 transition">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900">{{ $form->title }}</div>
                                @if($form->description)
                                    <div class="text-xs text-gray-600 mt-1">{{ \Illuminate\Support\Str::limit($form->description, 120) }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $form->original_name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $sizeLabel }}</td>
                            <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">{{ $form->created_at->format('M j, Y g:i A') }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex flex-wrap justify-center gap-2">
                                    <a href="{{ route('forms.view', $form) }}" target="_blank" rel="noopener"
                                       class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded text-xs font-medium">View / print</a>
                                    <a href="{{ route('forms.download', $form) }}"
                                       class="bg-slate-600 hover:bg-slate-700 text-white px-3 py-1 rounded text-xs font-medium">Download</a>
                                    <form method="POST" action="{{ route('forms.destroy', $form) }}" class="inline" onsubmit="return confirm('Remove this uploaded form file?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-medium">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-14 px-4 text-gray-500">
                                <span class="text-2xl block mb-2" aria-hidden="true">📄</span>
                                <span class="font-semibold text-gray-700">No uploaded forms yet</span>
                                <p class="text-sm mt-1 max-w-md mx-auto">Use the upload section above to add PDF, Word, or image templates for printing.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($forms instanceof \Illuminate\Pagination\LengthAwarePaginator && $forms->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">
                {{ $forms->links() }}
            </div>
        @endif
    </div>

</div>

@endsection
