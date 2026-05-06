<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ImportExportController extends Controller
{
    public function index()
    {
        return view('import-export.index');
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT (BASIC PLACEHOLDER - CSV READY)
    |--------------------------------------------------------------------------
    */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'category' => 'required|string',
        ]);

        // ⚠️ For now: simple placeholder
        // (We can upgrade to Laravel Excel later)

        return back()->with('success', 'Import feature ready for upgrade (CSV/Excel integration next step).');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT (SIMPLE JSON DOWNLOAD FOR NOW)
    |--------------------------------------------------------------------------
    */
    public function export($type)
    {
        if ($type === 'clients') {
            $data = Client::all();
        } else {
            return back()->with('error', 'Invalid export type');
        }

        return response()->json($data);
    }
}
