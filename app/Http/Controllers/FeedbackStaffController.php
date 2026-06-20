<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\FeedbackRating;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FeedbackStaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $feedback = (new FeedbackRating())->getTable();
        $treatment = (new Treatment())->getTable();
        $appointment = (new Appointment())->getTable();

        $feedbacks = DB::table($feedback, 'feedback_ratings')
            ->join($appointment . ' as appointments', 'feedback_ratings.appointment_id', 'appointments.appointment_id')
            ->join($treatment . ' as treatments', 'appointments.treatment_id', 'treatments.treatment_id')
            ->where('appointments.assign_staff_id', '=', Auth::id())
            ->select('feedback_ratings.*', 'appointments.treatment_id', 'treatments.title')
            ->paginate(5);

        return view('feedback.index', compact('feedbacks'));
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
