<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StaffAppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointment = (new Appointment())->getTable();
        $user = (new User())->getTable();
        $treats = (new Treatment())->getTable();
        $listdata = DB::table($appointment, 'appointment')
            ->join($user . ' as user', 'user.id', 'appointment.user_id')
            ->join($treats . ' as treats', 'treats.treatment_id', 'appointment.treatment_id')
            ->select('appointment.*', 'user.name', 'treats.title')
            ->where('assign_staff_id', Auth::user()->id)
            ->get();
        return view('appointment.index', compact('listdata'));
    }

    public function updateStatus($appointment_id)
    {
        $appointment = Appointment::findOrFail($appointment_id);
        $appointment->status = 3;
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment status updated to no show.');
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
