<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\GeneralIntakeForm;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $clients = Client::query();

        $total = (clone $clients)->count();

        $male = (clone $clients)
            ->where('gender', 'Male')
            ->count();

        $female = (clone $clients)
            ->where('gender', 'Female')
            ->count();

        $pwd = (clone $clients)
            ->where('is_pwd', 1)
            ->count();

        $pregnant = (clone $clients)
            ->where('is_pregnant', 1)
            ->count();

        $solo_parent = (clone $clients)
            ->where(function ($q) {
                $q->where('is_solo_parent', 1)
                    ->orWhere('sector', 'Solo Parent');
            })
            ->count();

        $indigenous = (clone $clients)
            ->where('is_indigenous', 1)
            ->count();

        $senior = (clone $clients)
            ->whereNotNull('birthdate')
            ->whereRaw('TIMESTAMPDIFF(YEAR, birthdate, ?) >= 60', [$today])
            ->count();

        $youth = (clone $clients)
            ->whereNotNull('birthdate')
            ->whereRaw('TIMESTAMPDIFF(YEAR, birthdate, ?) < 18', [$today])
            ->count();

        $adults = (clone $clients)
            ->whereNotNull('birthdate')
            ->whereRaw('TIMESTAMPDIFF(YEAR, birthdate, ?) BETWEEN 18 AND 59', [$today])
            ->count();

        $recentClients = Client::latest()
            ->take(5)
            ->get();

        $appointments = Appointment::whereDate('appointment_date', '>=', $today)
            ->orderBy('appointment_date', 'asc')
            ->get();

        $generalIntakeCount = GeneralIntakeForm::count();

        $scholarshipIndigencyCount = (clone $clients)->where(function ($q) {
            $q->where(function ($q2) {
                $q2->where('assistance_type', 'like', '%scholar%')
                    ->where('assistance_type', 'like', '%indigen%');
            })->orWhere(function ($q2) {
                $q2->where('assistance_type', 'like', '%scholar%')
                    ->where('case_description', 'like', '%indigen%');
            });
        })->count();

        $scholarshipApplicationCount = (clone $clients)->where('assistance_type', 'like', '%scholar%')
            ->count();

        $pwdCashGiftCount = (clone $clients)->where(function ($q) {
            $q->where('assistance_type', 'like', '%cash gift%')
                ->orWhere('assistance_type', 'like', '%pwd cash%')
                ->orWhere('case_description', 'like', '%cash gift%');
        })->count();

        $soloParentAnnexCount = (clone $clients)->where(function ($q) {
            $q->where('is_solo_parent', 1)->orWhere('sector', 'Solo Parent');
        })->where(function ($q) {
            $q->where('case_description', 'like', '%annex%')
                ->orWhere('assistance_type', 'like', '%annex%');
        })->count();

        $soloParentApplicationCount = max(0, $solo_parent - $soloParentAnnexCount);

        /*
        |--------------------------------------------------------------------------
        | Application module stats (aligned with sidebar: own table vs client registry)
        |--------------------------------------------------------------------------
        */
        $applicationModuleStats = [
            [
                'label' => 'General Intake Form',
                'count' => $generalIntakeCount,
                'url' => route('general-intake.index'),
                'hint' => 'Rows in General Intake table',
            ],
            [
                'label' => 'Indigency Scorecard',
                'count' => (clone $clients)->where(function ($q) {
                    $q->where('assistance_type', 'like', '%indigen%')
                        ->orWhere('case_description', 'like', '%indigen%')
                        ->orWhere('case_description', 'like', '%scorecard%');
                })->count(),
                'url' => route('applications.show', 'indigency-scorecard'),
                'hint' => 'MSWD clients (assistance / case notes)',
            ],
            [
                'label' => 'Scholarship Application',
                'count' => $scholarshipApplicationCount,
                'url' => route('applications.show', 'scholarship-application'),
                'hint' => 'MSWD clients with scholarship assistance',
            ],
            [
                'label' => 'PWD Cash Gift',
                'count' => $pwdCashGiftCount,
                'url' => route('applications.show', 'pwd-cash-gift'),
                'hint' => 'MSWD clients (cash gift / PWD cash)',
            ],
            [
                'label' => 'Scholarship Indigency',
                'count' => $scholarshipIndigencyCount,
                'url' => route('applications.show', 'scholarship-indigency'),
                'hint' => 'MSWD clients (scholarship + indigency)',
            ],
            [
                'label' => 'AICS Info Sheet',
                'count' => (clone $clients)->where(function ($q) {
                    $q->where('assistance_type', 'like', '%aics%')
                        ->orWhere('case_description', 'like', '%aics%');
                })->count(),
                'url' => route('applications.show', 'aics-info-sheet'),
                'hint' => 'MSWD clients (AICS)',
            ],
            [
                'label' => 'Ineligibility Certificate',
                'count' => (clone $clients)->where(function ($q) {
                    $q->where('assistance_type', 'like', '%ineligib%')
                        ->orWhere('case_description', 'like', '%ineligib%')
                        ->orWhere('case_description', 'like', '%disapprov%');
                })->count(),
                'url' => route('applications.show', 'ineligibility-certificate'),
                'hint' => 'MSWD clients (ineligibility / disapproval)',
            ],
            [
                'label' => 'PWD Registry',
                'count' => (clone $clients)->where('is_pwd', 1)->count(),
                'url' => route('applications.show', 'pwd-registry'),
                'hint' => 'MSWD clients flagged PWD',
            ],
            [
                'label' => 'Identification / Registration',
                'count' => (clone $clients)->where(function ($q) {
                    $q->where('assistance_type', 'like', '%identif%')
                        ->orWhere('assistance_type', 'like', '%registr%')
                        ->orWhere('case_description', 'like', '%identif%')
                        ->orWhere('case_description', 'like', '%registr%');
                })->count(),
                'url' => route('applications.show', 'identification-registration'),
                'hint' => 'MSWD clients (ID / registration)',
            ],
            [
                'label' => 'Solo Parent Annex B',
                'count' => $soloParentAnnexCount,
                'url' => route('applications.show', 'solo-parent-annex-b'),
                'hint' => 'Solo parent clients (annex noted)',
            ],
            [
                'label' => 'Solo Parent Application',
                'count' => $soloParentApplicationCount,
                'url' => route('applications.show', 'solo-parent-application'),
                'hint' => 'Other solo parent client records',
            ],
            [
                'label' => 'Application Form',
                'count' => $total,
                'url' => route('applications.show', 'application-form'),
                'hint' => 'All MSWD registered clients',
            ],
        ];

        return view('dashboard', [
            'total' => $total,
            'male' => $male,
            'female' => $female,
            'pwd' => $pwd,
            'pregnant' => $pregnant,
            'solo_parent' => $solo_parent,
            'indigenous' => $indigenous,
            'senior' => $senior,
            'youth' => $youth,
            'adults' => $adults,
            'recentClients' => $recentClients,
            'appointments' => $appointments,
            'applicationModuleStats' => $applicationModuleStats,
        ]);
    }
}
