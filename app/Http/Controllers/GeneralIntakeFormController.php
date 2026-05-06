<?php

namespace App\Http\Controllers;

use App\Models\GeneralIntakeForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GeneralIntakeFormController extends Controller
{
    public function index(Request $request): View
    {

        $query = GeneralIntakeForm::query();

        if ($search = $request->string('search')->trim()->toString()) {

            $query->where(function ($q) use ($search) {

                $q->where('client_surname', 'like', "%{$search}%")

                    ->orWhere('client_given_name', 'like', "%{$search}%")

                    ->orWhere('client_middle_name', 'like', "%{$search}%")

                    ->orWhere('intake_interview_no', 'like', "%{$search}%")

                    ->orWhere('client_mobile', 'like', "%{$search}%");

            });

        }

        $forms = $query->latest()->paginate(10)->withQueryString();

        return view('general-intake.index', compact('forms'));

    }

    public function create(): View
    {

        return view('general-intake.create');

    }

    public function store(Request $request): RedirectResponse
    {

        $validated = $this->validated($request);

        $familyComposition = $this->familyCompositionFromRequest($request);

        GeneralIntakeForm::create([

            ...$validated,

            'beneficiary_same_as_above' => $request->boolean('beneficiary_same_as_above'),

            'family_composition' => $familyComposition,

        ]);

        return redirect()

            ->route('general-intake.index')

            ->with('success', 'General intake form saved successfully.');

    }

    public function show(GeneralIntakeForm $generalIntakeForm): View
    {

        return view('general-intake.show', compact('generalIntakeForm'));

    }

    public function edit(GeneralIntakeForm $generalIntakeForm): View
    {

        return view('general-intake.edit', compact('generalIntakeForm'));

    }

    public function update(Request $request, GeneralIntakeForm $generalIntakeForm): RedirectResponse
    {

        $validated = $this->validated($request);

        $familyComposition = $this->familyCompositionFromRequest($request);

        $generalIntakeForm->update([

            ...$validated,

            'beneficiary_same_as_above' => $request->boolean('beneficiary_same_as_above'),

            'family_composition' => $familyComposition,

        ]);

        return redirect()

            ->route('general-intake.index')

            ->with('success', 'General intake form updated successfully.');

    }

    public function destroy(GeneralIntakeForm $generalIntakeForm): RedirectResponse
    {

        $generalIntakeForm->delete();

        return redirect()

            ->route('general-intake.index')

            ->with('success', 'General intake record deleted.');

    }

    private function validated(Request $request): array
    {

        return $request->validate([

            'date_of_interview' => 'nullable|date',

            'intake_interview_no' => 'nullable|string|max:255',

            'category' => 'nullable|array',

            'category.*' => 'string|max:255',

            'other_referral' => 'nullable|string|max:255',

            'client_surname' => 'nullable|string|max:255',

            'client_given_name' => 'nullable|string|max:255',

            'client_middle_name' => 'nullable|string|max:255',

            'client_extension' => 'nullable|string|max:255',

            'client_age' => 'nullable|string|max:255',

            'client_sex' => 'nullable|string|max:255',

            'client_nickname' => 'nullable|string|max:255',

            'client_civil_status' => 'nullable|string|max:255',

            'client_birthdate' => 'nullable|date',

            'client_place_of_birth' => 'nullable|string|max:255',

            'client_religion' => 'nullable|string|max:255',

            'client_skills_hobby' => 'nullable|string|max:255',

            'client_present_address' => 'nullable|string',

            'client_landline' => 'nullable|string|max:255',

            'client_mobile' => 'nullable|string|max:255',

            'client_email' => 'nullable|email|max:255',

            'client_educational_attainment' => 'nullable|string|max:255',

            'client_trabaho' => 'nullable|string|max:255',

            'client_buwanang_kita' => 'nullable|string|max:255',

            'beneficiary_same_as_above' => 'nullable|boolean',

            'beneficiary_surname' => 'nullable|string|max:255',

            'beneficiary_given_name' => 'nullable|string|max:255',

            'beneficiary_middle_name' => 'nullable|string|max:255',

            'beneficiary_extension' => 'nullable|string|max:255',

            'beneficiary_age' => 'nullable|string|max:255',

            'beneficiary_sex' => 'nullable|string|max:255',

            'beneficiary_relasyon' => 'nullable|string|max:255',

            'beneficiary_civil_status' => 'nullable|string|max:255',

            'beneficiary_birthdate' => 'nullable|date',

            'beneficiary_place_of_birth' => 'nullable|string|max:255',

            'beneficiary_religion' => 'nullable|string|max:255',

            'beneficiary_trabaho' => 'nullable|string|max:255',

            'beneficiary_skills_hobby' => 'nullable|string|max:255',

            'beneficiary_buwanang_kita' => 'nullable|string|max:255',

            'beneficiary_address' => 'nullable|string',

            'supporting_info' => 'nullable|array',

            'supporting_info.*' => 'string|max:255',

            'family_name' => 'nullable|array',

            'family_age' => 'nullable|array',

            'family_birthdate' => 'nullable|array',

            'family_sex' => 'nullable|array',

            'family_relationship' => 'nullable|array',

            'family_education' => 'nullable|array',

            'family_occupation_income' => 'nullable|array',

        ]);

    }

    private function familyCompositionFromRequest(Request $request): array
    {

        $familyComposition = [];

        for ($i = 0; $i < 5; $i++) {

            $row = [

                'name' => $request->input("family_name.$i"),

                'age' => $request->input("family_age.$i"),

                'birthdate' => $request->input("family_birthdate.$i"),

                'sex' => $request->input("family_sex.$i"),

                'relationship' => $request->input("family_relationship.$i"),

                'education' => $request->input("family_education.$i"),

                'occupation_income' => $request->input("family_occupation_income.$i"),

            ];

            if (collect($row)->filter()->isNotEmpty()) {

                $familyComposition[] = $row;

            }

        }

        return $familyComposition;

    }

}
