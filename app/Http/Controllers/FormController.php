<?php

namespace App\Http\Controllers;

use App\Models\UploadedForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FormController extends Controller
{
    public function index(Request $request): View
    {
        $forms = UploadedForm::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = '%'.$request->string('search').'%';
                $q->where(function ($q2) use ($s) {
                    $q2->where('title', 'like', $s)
                        ->orWhere('description', 'like', $s)
                        ->orWhere('original_name', 'like', $s);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('forms.index', compact('forms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'form_file' => 'required|file|max:20480|mimes:pdf,doc,docx,png,jpg,jpeg,gif,webp',
        ]);

        $file = $request->file('form_file');
        $path = $file->store('uploaded-forms', 'public');

        UploadedForm::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'stored_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size_bytes' => $file->getSize() ?: 0,
        ]);

        return redirect()->route('forms.index')
            ->with('success', 'Form file uploaded successfully.');
    }

    public function viewForm(UploadedForm $uploadedForm): BinaryFileResponse
    {
        if (! Storage::disk('public')->exists($uploadedForm->stored_path)) {
            abort(404);
        }

        return Storage::disk('public')->response(
            $uploadedForm->stored_path,
            $uploadedForm->original_name,
            [],
            'inline'
        );
    }

    public function download(UploadedForm $uploadedForm): BinaryFileResponse
    {
        if (! Storage::disk('public')->exists($uploadedForm->stored_path)) {
            abort(404);
        }

        return Storage::disk('public')->download($uploadedForm->stored_path, $uploadedForm->original_name);
    }

    public function destroy(UploadedForm $uploadedForm): RedirectResponse
    {
        if (Storage::disk('public')->exists($uploadedForm->stored_path)) {
            Storage::disk('public')->delete($uploadedForm->stored_path);
        }

        $uploadedForm->delete();

        return redirect()->route('forms.index')
            ->with('success', 'Uploaded form removed.');
    }
}
