<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\FeedbackRating;
use App\Models\Treatment;
use App\Models\TreatmentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuestTreatmentViewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $feedback = (new FeedbackRating())->getTable();
        $treatment = (new Treatment())->getTable();
        $treatment_categories = (new TreatmentCategory())->getTable();
        $appointments = (new Appointment())->getTable();

        $feedbacks = DB::table($feedback, 'feedback_ratings')
            ->join($appointments . ' as appointments', 'feedback_ratings.appointment_id', 'appointments.appointment_id')
            ->join($treatment . ' as treatments', 'appointments.treatment_id', 'treatments.treatment_id')
            ->select('feedback_ratings.*', 'appointments.treatment_id', 'treatments.title')
            ->paginate(5);

        $listdata = DB::table($treatment, 'treatments')
            ->join($treatment_categories . ' as treatment_categories', 'treatments.treatment_category_id', 'treatment_categories.treatment_category_id')
            ->where('treatment_categories.type', 'like', "%$search%")
            ->where('treatments.is_active', 1)
            ->select('treatments.*', 'treatment_categories.type')
            ->get();

        return view('treatment.guest_show', compact('listdata', 'feedbacks'));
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
