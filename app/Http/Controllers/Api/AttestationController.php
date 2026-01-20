<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AttestationController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function generatePDF($userId)
    {
        $user = User::with('presences.course')->findOrFail($userId);
        $pdf = Pdf::loadView('pdf.attestation', compact('user'))->setPaper('A4', 'portrait');

        return $pdf->download('attestation_' . $user->nom . '.pdf');
    }
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
