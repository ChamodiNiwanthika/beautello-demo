<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointment = (new Appointment())->getTable();
        $user = (new User())->getTable();
        $categories = (new Treatment())->getTable();
        $listdata = DB::table($appointment, 'appointment')
            ->join($user . ' as user', 'user.id', 'appointment.user_id')
            ->join($categories . ' as categories', 'categories.treatment_id', 'appointment.treatment_id')
            ->select('appointment.*', 'user.name', 'categories.title')
            ->get();
        return view('appointment.index', compact('listdata'));
    }

    public function updateStatus($appointment_id)
    {
        $appointment = Appointment::findOrFail($appointment_id);
        $appointment->status = 8;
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
    public function edit(string $appointment_id)
    {
        $data = Appointment::find($appointment_id);
        $formattedTime = Carbon::parse($data->time)->format('H:i');
        $treats = Treatment::get();
        $staff = User::where('user_role_id', 2)->get();
        return view('appointment.assign', compact('treats', 'data', 'formattedTime', 'staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $appointment_id)
    {
        try {

            $user = Appointment::find($appointment_id);
            $user->status = 7;
            $user->assign_staff_id = $request->get('staff');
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
