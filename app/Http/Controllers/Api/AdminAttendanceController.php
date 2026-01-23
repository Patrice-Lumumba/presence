<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminAttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    //Forcer la clôture

    public function forceClose($id)
    {
        $attendance = Presence::findOrFail($id);

        if ($attendance->status === 'completed') {
            return response()->json([
                'message' => 'Déjà clôturée'
            ]);
        }

        $attendance->check_out_at = now();
        $attendance->duration_minutes =
            Carbon::parse($attendance->check_in_at)
                ->diffInMinutes($attendance->check_out_at);

        $attendance->status = 'completed';
        $attendance->save();

        return response()->json([
            'message' => 'Présence clôturée par admin'
        ]);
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
