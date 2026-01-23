<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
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

    public function generate($studentId, $courseId)
    {
        $attendances = Attendance::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->where('status', 'completed')
            ->get();

        $totalMinutes = $attendances->sum('duration_minutes');

        if ($totalMinutes < 60) {
            return response()->json([
                'message' => 'Présence insuffisante'
            ], 403);
        }

        $pdf = PDF::loadView('pdf.attestation', [
            'student' => $attendances->first()->student,
            'course' => $attendances->first()->course,
            'totalMinutes' => $totalMinutes
        ]);

        $path = 'certificates/attestation_'.$studentId.'_'.$courseId.'.pdf';
        $pdf->save(storage_path('app/public/'.$path));

        Attendance::create([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'total_minutes' => $totalMinutes,
            'pdf_path' => $path,
            'generated_at' => now()
        ]);

        return response()->download(storage_path('app/public/'.$path));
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
