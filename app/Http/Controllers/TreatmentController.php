<?php

namespace App\Http\Controllers;

use App\Http\Requests\TreatmentStoreRequest;
use App\Http\Requests\TreatmentUpdateRequest;
use App\Models\Treatment;
use App\Models\TreatmentCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TreatmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $treatment = (new Treatment())->getTable();
        $listdata = DB::table($treatment, 'treatment')
            ->where('treatment.is_active', 1)
            ->get();

        return view('treatment.index', compact('listdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = TreatmentCategory::get();
        return view('treatment.create', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TreatmentStoreRequest $request)
    {
        try {

            $treatment = new Treatment();
            $treatment->title = $request->get('title');
            $treatment->price = $request->get('price');
            $treatment->treatment_category_id = $request->get('type');
            $treatment->is_active = 1;
            if ($request->hasFile('image')) {
                $treatment->image = Storage::disk('public')->putFile('treatment', $request->file('image'));
            }
            $treatment->save();

            return redirect()->route('treatment.index')->with('success_msg', 'Created Successfully');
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
    public function edit(string $treatment_id)
    {
        $data = Treatment::find($treatment_id);
        $categories = TreatmentCategory::all();
        return view('treatment.edit', compact('data', 'categories'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(TreatmentUpdateRequest $request, string $treatment_id)
    {
        try {
            $treatment = Treatment::find($treatment_id);
            $treatment->title = $request->get('title');
            $treatment->price = $request->get('price');
            $treatment->treatment_category_id = $request->get('type');
            $treatment->is_active =  $request->get('status');

            if ($request->hasFile('image')) {
                $treatment->image = Storage::disk('public')->putFile('treatment', $request->file('image'));
            }
            $treatment->save();

            return redirect()->route('treatment.index')->with('success_msg', 'Updated Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $treatment_id)
    {
        try {

            $treatment = Treatment::find($treatment_id);
            $treatment->delete();

            return redirect()->route('treatment.index')->with('success_msg', 'Deleted Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
