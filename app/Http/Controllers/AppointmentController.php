<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppointmentStoreRequest;
use App\Http\Requests\AppointmentUpdateRequest;
use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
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
            ->where('user_id', Auth::user()->id)
            ->get();
        return view('appointment.index', compact('listdata'));
    }

    public function getAvailableTimeSlots(Request $request)
    {
        // Get the active user count with user_role_id = 2
        $activeUserCount = User::where('user_role_id', 2)
            ->where('is_active', 1)
            ->count();

        $date = $request->input('date');

        // Retrieve the appointment counts for each time slot on the given date
        $appointmentCounts = Appointment::where('date', $date)
            ->select('time', DB::raw('count(*) as count'))
            ->groupBy('time')
            ->pluck('count', 'time')
            ->mapWithKeys(function ($count, $time) {
                return [date("H:i", strtotime($time)) => $count];
            });

        // Define the time range for available slots
        $start_time = strtotime("09:00:00");
        $end_time = strtotime("17:00:00");
        $interval = 60 * 60;

        // Build the list of available time slots
        $time_slots = [];
        while ($start_time < $end_time) {
            $formatted_time = date("H:i", $start_time);

            if (!isset($appointmentCounts[$formatted_time]) || $appointmentCounts[$formatted_time] < $activeUserCount) {
                $time_slots[] = $formatted_time;
            }

            $start_time += $interval;
        }

        return response()->json(['available_slots' => $time_slots]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $treatment_id = request()->input('treatment_id');
        $categories = Treatment::where('is_active', 1)->get();
        $treatment = Treatment::find($treatment_id);

        // Generate time slots
        $start_time = strtotime("09:00:00");
        $end_time = strtotime("17:00:00");
        $interval = 60 * 60;


        return view('appointment.create', compact('categories', 'treatment_id', 'treatment'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AppointmentStoreRequest $request)
    {
        try {

            $lastAppointmentNo = Appointment::max('appointment_no');
            $newAppointmentNo = ($lastAppointmentNo ?? 100099) + 1;

            $appointment = new Appointment();
            $appointment->appointment_no = $newAppointmentNo;
            $appointment->date = $request->get('date');
            $appointment->time = $request->get('time');
            $appointment->treatment_id = $request->get('type');
            $appointment->price = $request->get('price');
            $appointment->status = 0;
            $appointment->user_id = Auth::user()->id;
            $appointment->save();

            return redirect()->route('appointment.index')->with('success_msg', 'Created Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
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

        // Get the list of active categories
        $categories = Treatment::where('is_active', 1)->get();

        // Time slot configuration
        $start_time = strtotime("09:00:00");
        $end_time = strtotime("17:00:00");
        $interval = 60 * 60;

        // Create a list of all time slots
        $all_time_slots = [];
        while ($start_time < $end_time) {
            $all_time_slots[] = date("H:i", $start_time);
            $start_time += $interval;
        }

        // Retrieve the already booked time slots for the same date
        $booked_time_slots = Appointment::where('date', $data->date)
            ->pluck('time')
            ->map(function ($time) {
                return date("H:i", strtotime($time));
            })
            ->toArray();

        // Generate the list of available time slots
        $available_time_slots = array_diff($all_time_slots, $booked_time_slots);

        // Ensure the current appointment time is included in available slots
        if (!in_array($data->time, $available_time_slots)) {
            $available_time_slots[] = $data->time;
        }

        // Move the selected slot to the top of the list
        if (in_array($data->time, $available_time_slots)) {
            $available_time_slots = array_diff($available_time_slots, [$data->time]);
            array_unshift($available_time_slots, $data->time);
        }

        return view('appointment.edit', compact('categories', 'data', 'available_time_slots'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AppointmentUpdateRequest $request, string $appointment_id)
    {
        try {


            $appointment = Appointment::find($appointment_id);
            $appointment->date = $request->get('date');
            $appointment->time = $request->get('time');
            $appointment->treatment_id = $request->get('type');
            $appointment->price = $request->get('price');
            $appointment->status = 0;
            $appointment->user_id = Auth::user()->id;
            $appointment->save();

            return redirect()->route('appointment.index')->with('success_msg', 'Updated Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $appointment_id)
    {
        try {

            $appointment = Appointment::find($appointment_id);
            $appointment->delete();

            return redirect()->route('appointment.index')->with('success_msg', 'Deleted Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
