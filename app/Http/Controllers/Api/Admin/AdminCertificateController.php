<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminCertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
                'message' => 'Présence insuffisante',
            ], 403);
        }

        $pdf = PDF::loadView('pdf.attestation', [
            'student' => $attendances->first()->student,
            'course' => $attendances->first()->course,
            'totalMinutes' => $totalMinutes,
        ]);

        $path = "certificates/attestation_{$studentId}_{$courseId}.pdf";
        $pdf->save(storage_path("app/public/$path"));

        /*AttendanceCertificate::create([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'total_minutes' => $totalMinutes,
            'pdf_path' => $path,
            'generated_at' => now(),
        ]);*/

        return response()->download(storage_path("app/public/$path"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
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
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
