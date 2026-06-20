<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedbackRatingRequest;
use App\Models\Appointment;
use App\Models\FeedbackRating;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FeedbackController extends Controller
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
    public function create()
    {
        $appointment_id = request()->query('appointment_id');
        return view('feedback.create', compact('appointment_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FeedbackRatingRequest $request)
    {

        $feedback = new FeedbackRating();
        $feedback->rating = $request->rating;
        $feedback->date = Carbon::now();
        $feedback->comment = $request->comment;
        $feedback->appointment_id = $request->appointment_id;
        $feedback->save();

        $appointment = Appointment::find($feedback->appointment_id);
        $appointment->status = 4;
        $appointment->save();

        return redirect()->route('appointment.index')->with('success_msg', 'Thank you for your feedback!');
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
