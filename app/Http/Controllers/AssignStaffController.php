<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AssignStaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $appointment_id)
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
    public function edit(string $appointment_id)
    {
        $data = Appointment::find($appointment_id);
        $formattedTime = Carbon::parse($data->time)->format('H:i');
        $treats = Treatment::get();
        $staff = User::where('user_role_id', 2)->get();
        return view('appointment.appoinment_approve', compact('treats', 'data', 'formattedTime', 'staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $appointment_id)
    {
        try {

            $user = Appointment::find($appointment_id);

            $user->status = $request->get('status');
            $user->save();

            return redirect()->route('admin_appointment.index')->with('success_msg', 'Updated Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
