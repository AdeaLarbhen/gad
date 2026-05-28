<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipIndigency;
use App\Support\ResidentResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScholarshipIndigencyController extends Controller
{
    public function index(Request $request): View
    {
        $query = ScholarshipIndigency::query();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('applicant_surname', 'like', "%{$search}%")
                    ->orWhere('applicant_given_name', 'like', "%{$search}%")
                    ->orWhere('applicant_middle_name', 'like', "%{$search}%")
                    ->orWhere('applicant_mobile', 'like', "%{$search}%")
                    ->orWhere('applicant_email', 'like', "%{$search}%")
                    ->orWhere('assessor_name', 'like', "%{$search}%")
                    ->orWhere('priority_category', 'like', "%{$search}%")
                    ->orWhere('remarks', 'like', "%{$search}%");
            });
        }

        $records = $query->latest()->paginate(10)->withQueryString();

        return view('scholarship-indigency.index', compact('records'));
    }

    public function create(): View
    {
        return view('scholarship-indigency.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $payload = $this->validated($request);
        $payload['total_score'] = $this->computeTotalScore($payload);
        $payload['priority_category'] = $this->computePriorityCategory($payload['total_score']);

        ScholarshipIndigency::create([
            ...$payload,
            'resident_id' => ResidentResolver::resolveFromClientFields($request, [
                'surname' => 'applicant_surname',
                'given_name' => 'applicant_given_name',
                'middle_name' => 'applicant_middle_name',
                'mobile' => 'applicant_mobile',
                'address' => 'applicant_barangay',
            ]),
            'submitted_by' => $request->user()?->id,
            'application_status' => 'Pending',
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('scholarship-indigency.index')
            ->with('success', 'Scholarship Indigency application saved successfully.');
    }

    public function show(ScholarshipIndigency $scholarshipIndigency): View
    {
        return view('scholarship-indigency.show', compact('scholarshipIndigency'));
    }

    public function edit(ScholarshipIndigency $scholarshipIndigency): View
    {
        return view('scholarship-indigency.edit', compact('scholarshipIndigency'));
    }

    public function update(Request $request, ScholarshipIndigency $scholarshipIndigency): RedirectResponse
    {
        $payload = $this->validated($request);
        $payload['total_score'] = $this->computeTotalScore($payload);
        $payload['priority_category'] = $this->computePriorityCategory($payload['total_score']);

        $scholarshipIndigency->update([
            ...$payload,
            'resident_id' => ResidentResolver::resolveFromClientFields($request, [
                'surname' => 'applicant_surname',
                'given_name' => 'applicant_given_name',
                'middle_name' => 'applicant_middle_name',
                'mobile' => 'applicant_mobile',
                'address' => 'applicant_barangay',
            ]) ?? $scholarshipIndigency->resident_id,
            'application_status' => $scholarshipIndigency->application_status === 'For Revision'
                ? 'Pending'
                : $scholarshipIndigency->application_status,
            'resubmitted_at' => $scholarshipIndigency->application_status === 'For Revision'
                ? now()
                : $scholarshipIndigency->resubmitted_at,
            'revision_notes' => $scholarshipIndigency->application_status === 'For Revision'
                ? null
                : $scholarshipIndigency->revision_notes,
        ]);

        return redirect()
            ->route('scholarship-indigency.index')
            ->with('success', 'Scholarship Indigency application updated successfully.');
    }

    public function destroy(ScholarshipIndigency $scholarshipIndigency): RedirectResponse
    {
        $scholarshipIndigency->delete();

        return redirect()
            ->route('scholarship-indigency.index')
            ->with('success', 'Scholarship Indigency application deleted successfully.');
    }

    private function computeTotalScore(array $payload): int
    {
        return (int) (
            ($payload['household_score'] ?? 0) +
            ($payload['employment_score'] ?? 0) +
            ($payload['income_score'] ?? 0) +
            ($payload['family_size_score'] ?? 0) +
            ($payload['water_sanitation_score'] ?? 0) +
            ($payload['electricity_score'] ?? 0) +
            ($payload['assets_score'] ?? 0) +
            ($payload['vulnerability_score'] ?? 0)
        );
    }

    private function computePriorityCategory(int $total): ?string
    {
        if ($total >= 8 && $total <= 12) {
            return 'Category A (High Priority)';
        }

        if ($total >= 13 && $total <= 17) {
            return 'Category B (Medium Priority)';
        }

        if ($total >= 18 && $total <= 23) {
            return 'Category C (Low Priority)';
        }

        return null;
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'application_date' => 'nullable|date',
            'resident_id' => 'nullable|exists:residents,id',
            'applicant_surname' => 'nullable|string|max:255',
            'applicant_given_name' => 'nullable|string|max:255',
            'applicant_middle_name' => 'nullable|string|max:255',
            'applicant_extension' => 'nullable|string|max:50',
            'applicant_mobile' => 'nullable|string|max:255',
            'applicant_email' => 'nullable|email|max:255',
            'applicant_barangay' => 'nullable|string|max:255',
            'assessment_date' => 'nullable|date',
            'assessor_name' => 'nullable|string|max:255',
            'household_score' => 'nullable|integer|min:1|max:3',
            'employment_score' => 'nullable|integer|min:1|max:3',
            'income_score' => 'nullable|integer|min:1|max:3',
            'family_size_score' => 'nullable|integer|min:1|max:3',
            'water_sanitation_score' => 'nullable|integer|min:1|max:3',
            'electricity_score' => 'nullable|integer|min:1|max:3',
            'assets_score' => 'nullable|integer|min:1|max:3',
            'vulnerability_score' => 'nullable|integer|min:1|max:2',
            'client_attestation_name' => 'nullable|string|max:255',
            'client_relationship_to_applicant' => 'nullable|string|max:255',
            'client_attestation_date' => 'nullable|date',
            'assessment_conducted_date' => 'nullable|date',
            'reviewed_by_name' => 'nullable|string|max:255',
            'noted_by_name' => 'nullable|string|max:255',
            'verification_result' => 'nullable|string|max:255',
            'verification_reason' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:2000',
        ]);
    }
}
