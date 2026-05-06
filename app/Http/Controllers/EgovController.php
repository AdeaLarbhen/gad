<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\GeneralIntakeForm;

class EgovController extends Controller
{
    public function show($uuid)
    {
        $client = Client::where('uuid', $uuid)->firstOrFail();

        return view('egov.client', compact('client'));
    }

    public function generalIntake(string $uuid)
    {
        $form = GeneralIntakeForm::where('uuid', $uuid)->firstOrFail();

        return view('egov.general-intake', compact('form'));
    }
}
