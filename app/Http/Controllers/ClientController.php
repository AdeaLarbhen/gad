<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\GeneralIntakeForm;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clientsQuery = Client::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $searchTerm = $request->search;
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('first_name', 'like', "%{$searchTerm}%")
                        ->orWhere('middle_name', 'like', "%{$searchTerm}%")
                        ->orWhere('last_name', 'like', "%{$searchTerm}%")
                        ->orWhere('gender', 'like', "%{$searchTerm}%")
                        ->orWhere('civil_status', 'like', "%{$searchTerm}%")
                        ->orWhere('sector', 'like', "%{$searchTerm}%")
                        ->orWhere('assistance_type', 'like', "%{$searchTerm}%")
                        ->orWhere('contact_number', 'like', "%{$searchTerm}%")
                        ->orWhereRaw("CONCAT(first_name,' ',last_name) LIKE ?", ["%{$searchTerm}%"])
                        ->orWhereRaw("CONCAT(first_name,' ',middle_name,' ',last_name) LIKE ?", ["%{$searchTerm}%"]);
                });
            });

        $intakeQuery = GeneralIntakeForm::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $searchTerm = $request->search;
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('client_surname', 'like', "%{$searchTerm}%")
                        ->orWhere('client_given_name', 'like', "%{$searchTerm}%")
                        ->orWhere('client_middle_name', 'like', "%{$searchTerm}%")
                        ->orWhere('intake_interview_no', 'like', "%{$searchTerm}%")
                        ->orWhere('client_mobile', 'like', "%{$searchTerm}%");
                });
            });

        $clientRows = $clientsQuery->latest()->get()->map(fn (Client $c) => [
            'kind' => 'client',
            'client' => $c,
            'sort' => $c->created_at?->timestamp ?? 0,
        ]);

        $intakeRows = $intakeQuery->latest()->get()->map(fn (GeneralIntakeForm $f) => [
            'kind' => 'general_intake',
            'intake' => $f,
            'sort' => $f->created_at?->timestamp ?? 0,
        ]);

        $merged = $clientRows->concat($intakeRows)->sortByDesc('sort')->values();

        $page = max(1, (int) $request->input('page', 1));
        $perPage = 10;
        $slice = $merged->slice(($page - 1) * $perPage, $perPage)->values();

        $records = new LengthAwarePaginator(
            $slice,
            $merged->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('clients.index', compact('records'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'birthdate' => 'required|date',
            'gender' => 'required|in:Male,Female',
            'civil_status' => 'nullable|string|max:50',
            'religion' => 'nullable|string|max:100',
            'nationality' => 'nullable|string|max:100',

            'occupation' => 'nullable|string|max:255',
            'monthly_income' => 'nullable|numeric',
            'education' => 'nullable|string|max:255',
            'employment_status' => 'nullable|string|max:255',
            'sector' => 'nullable|string|max:255',
            'household_size' => 'nullable|integer',

            'contact_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',

            'head_of_family' => 'nullable|string|max:255',
            'relationship' => 'nullable|string|max:100',
            'family_income' => 'nullable|numeric',

            'assistance_type' => 'nullable|string|max:255',
            'case_description' => 'nullable|string',
        ]);

        Client::create(array_merge(
            $validated,
            $this->booleanFields($request)
        ));

        return redirect()->route('clients.index')
            ->with('success', 'Client saved successfully!');
    }

    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'birthdate' => 'required|date',
            'gender' => 'required|in:Male,Female',
            'civil_status' => 'nullable|string|max:50',
            'religion' => 'nullable|string|max:100',
            'nationality' => 'nullable|string|max:100',

            'occupation' => 'nullable|string|max:255',
            'monthly_income' => 'nullable|numeric',
            'education' => 'nullable|string|max:255',
            'employment_status' => 'nullable|string|max:255',
            'sector' => 'nullable|string|max:255',
            'household_size' => 'nullable|integer',

            'contact_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',

            'head_of_family' => 'nullable|string|max:255',
            'relationship' => 'nullable|string|max:100',
            'family_income' => 'nullable|numeric',

            'assistance_type' => 'nullable|string|max:255',
            'case_description' => 'nullable|string',
        ]);

        $client->update(array_merge(
            $validated,
            $this->booleanFields($request)
        ));

        return redirect()->route('clients.index')
            ->with('success', 'Client updated successfully!');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client deleted successfully!');
    }

    private function booleanFields(Request $request)
    {
        return [
            'is_pwd' => $request->boolean('is_pwd'),
            'is_senior' => $request->boolean('is_senior'),
            'is_pregnant' => $request->boolean('is_pregnant'),
            'is_solo_parent' => $request->boolean('is_solo_parent'),
            'is_4ps' => $request->boolean('is_4ps'),
            'is_indigenous' => $request->boolean('is_indigenous'),
        ];
    }
}
