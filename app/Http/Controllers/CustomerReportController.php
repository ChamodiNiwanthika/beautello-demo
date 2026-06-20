<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $annualUserRegistrationData = User::select(DB::raw('YEAR(created_at) as year'), DB::raw('COUNT(*) as registration_count'))
            ->where('user_role_id', 3)
            ->groupBy(DB::raw('YEAR(created_at)'))
            ->pluck('registration_count', 'year');

        return view('annual_customer.index', compact('annualUserRegistrationData'));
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
