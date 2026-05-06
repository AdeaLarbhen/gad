<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ApplicationFormController extends Controller
{
    /**
     * Allowed MSWD Application Forms
     */
    private array $forms = [
        'general-intake' => 'General Intake Form',
        'indigency-scorecard' => 'Indigency Assessment Scorecard for General Use',
        'scholarship-application' => 'Scholarship Application Form',
        'pwd-cash-gift' => 'Information Sheet of the Applicant for PWD Cash Gift Program',
        'scholarship-indigency' => 'Indigency Assessment for Scholarship Program',
        'aics-info-sheet' => 'Info Sheet Request for AICS',
        'ineligibility-certificate' => 'Certificate of Ineligibility / Disapproval',
        'pwd-registry' => 'Philippine Registry for Persons with Disabilities Version 4.0',
        'identification-registration' => 'Identification / Registration',
        'solo-parent-annex-b' => 'Annex Form B - Solo Parent Releasing Form',
        'solo-parent-application' => 'Solo Parent Application Form',
        'application-form' => 'Application Form',
    ];

    /**
     * Show application form page
     */
    public function show(string $form): View
    {
        // validate form exists
        abort_unless(array_key_exists($form, $this->forms), 404, 'Form not found.');

        return view('applications.show', [
            'formKey' => $form,
            'formTitle' => $this->forms[$form],
        ]);
    }
}
