<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipIndigencyForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScholarshipIndigencyController extends Controller
{
    public function index(Request $request): View
    {
        $query = ScholarshipIndigencyForm::query();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('applicant_surname', 'like', "%{$search}%")
                  ->orWhere('applicant_given_name', 'like', "%{$search}%")
                  ->orWhere('applicant_middle_name', 'like', "%{$search}%")
                  ->orWhere('reference_no', 'like', "%{$search}%")
                  ->orWhere('applicant_mobile', 'like', "%{$search}%")
                  ->orWhere('applicant_school', 'like', "%{$search}%");
            });
        }

        if ($category = $request->string('category')->trim()->toString()) {
            $query->where('indigency_category', $category);
        }

        $records = $query->latest()->paginate(15)->withQueryString();

        return view('scholarship-indigency.index', compact('records'));
    }

    public function create(): View
    {
        return view('scholarship-indigency.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        // Compute total score
        $scores = [
            $validated['score_housing'] ?? 0,
            $validated['score_employment'] ?? 0,
            $validated['score_income'] ?? 0,
            $validated['score_family_size'] ?? 0,
            $validated['score_water_sanitation'] ?? 0,
            $validated['score_electricity'] ?? 0,
            $validated['score_assets'] ?? 0,
            $validated['score_vulnerability'] ?? 0,
        ];

        $total = array_sum($scores);
        $validated['total_score'] = $total;
        $validated['indigency_category'] = $total <= 12 ? 'A' : ($total <= 17 ? 'B' : 'C');

        ScholarshipIndigencyForm::create($validated);

        return redirect()
            ->route('scholarship-indigency.index')
            ->with('success', 'Scholarship Indigency Assessment saved successfully.');
    }

    public function show(ScholarshipIndigencyForm $scholarshipIndigency): View
    {
        return view('scholarship-indigency.show', compact('scholarshipIndigency'));
    }

    public function edit(ScholarshipIndigencyForm $scholarshipIndigency): View
    {
        return view('scholarship-indigency.edit', compact('scholarshipIndigency'));
    }

    public function update(Request $request, ScholarshipIndigencyForm $scholarshipIndigency): RedirectResponse
    {
        $validated = $this->validated($request);

        $scores = [
            $validated['score_housing'] ?? 0,
            $validated['score_employment'] ?? 0,
            $validated['score_income'] ?? 0,
            $validated['score_family_size'] ?? 0,
            $validated['score_water_sanitation'] ?? 0,
            $validated['score_electricity'] ?? 0,
            $validated['score_assets'] ?? 0,
            $validated['score_vulnerability'] ?? 0,
        ];

        $total = array_sum($scores);
        $validated['total_score'] = $total;
        $validated['indigency_category'] = $total <= 12 ? 'A' : ($total <= 17 ? 'B' : 'C');

        $scholarshipIndigency->update($validated);

        return redirect()
            ->route('scholarship-indigency.index')
            ->with('success', 'Scholarship Indigency Assessment updated successfully.');
    }

    public function destroy(ScholarshipIndigencyForm $scholarshipIndigency): RedirectResponse
    {
        $scholarshipIndigency->delete();

        return redirect()
            ->route('scholarship-indigency.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'assessment_date'           => 'nullable|date',
            'reference_no'              => 'nullable|string|max:255',
            'applicant_surname'         => 'nullable|string|max:255',
            'applicant_given_name'      => 'nullable|string|max:255',
            'applicant_middle_name'     => 'nullable|string|max:255',
            'applicant_extension'       => 'nullable|string|max:50',
            'applicant_age'             => 'nullable|string|max:10',
            'applicant_sex'             => 'nullable|string|max:20',
            'applicant_civil_status'    => 'nullable|string|max:50',
            'applicant_birthdate'       => 'nullable|date',
            'applicant_address'         => 'nullable|string',
            'applicant_mobile'          => 'nullable|string|max:20',
            'applicant_school'          => 'nullable|string|max:255',
            'applicant_course'          => 'nullable|string|max:255',
            'applicant_year_level'      => 'nullable|string|max:50',
            'applicant_gwa'             => 'nullable|string|max:10',
            'parent_name'               => 'nullable|string|max:255',
            'parent_relationship'       => 'nullable|string|max:100',
            'parent_occupation'         => 'nullable|string|max:255',
            'parent_monthly_income'     => 'nullable|string|max:50',
            'score_housing'             => 'nullable|integer|min:1|max:3',
            'score_employment'          => 'nullable|integer|min:1|max:3',
            'score_income'              => 'nullable|integer|min:1|max:3',
            'score_family_size'         => 'nullable|integer|min:1|max:3',
            'score_water_sanitation'    => 'nullable|integer|min:1|max:3',
            'score_electricity'         => 'nullable|integer|min:1|max:3',
            'score_assets'              => 'nullable|integer|min:1|max:3',
            'score_vulnerability'       => 'nullable|integer|min:1|max:2',
            'client_name_signatory'     => 'nullable|string|max:255',
            'client_relationship'       => 'nullable|string|max:100',
            'client_signature_date'     => 'nullable|date',
            'assessment_conducted_date' => 'nullable|date',
            'caseworker_name'           => 'nullable|string|max:255',
            'verifier_result'           => 'nullable|string|max:50',
            'disqualification_reason'   => 'nullable|string|max:500',
            'remarks'                   => 'nullable|string',
        ]);
    }
}
