<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerProfileUpdateRequest;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerUpdateController extends Controller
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
    public function edit(string $relation_id)
    {
        $customer = (new Customer())->getTable();
        $user = (new User())->getTable();

        $data = DB::table($user, 'user')
            ->join($customer . ' as customer', 'customer.relation_id', 'user.id')
            ->where('user.id', $relation_id)
            ->first();

        return view('update_customer.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerProfileUpdateRequest $request, string $id)
    {
        try {

            $user = User::find($id);
            $user->name = $request->get('name');
            $user->save();

            $customer = Customer::where('relation_id', $user->id)->first();

            $customer->contact_number = $request->get('contact_number');
            $customer->address = $request->get('address');
            $customer->save();


            return redirect()->back()->with('success_msg', 'Updated Successfully');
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
