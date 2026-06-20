<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerStatusUpdateRequest;
use App\Models\Customer;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customer = (new Customer())->getTable();
        $user = (new User())->getTable();
        $user_role = (new UserRole())->getTable();
        $listdata = DB::table($user, 'user')
            ->join($customer . ' as customer', 'customer.relation_id', 'user.id')
            ->where('user.is_active', 1)
            ->where('user.user_role_id', '!=', 1)->where('user.user_role_id', '!=', 2)
            ->get();

        return view('customer.index', compact('listdata'));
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
        $user_role = (new UserRole())->getTable();
        $data = DB::table($user, 'user')
            ->join($customer . ' as customer', 'customer.relation_id', 'user.id')
            ->join($user_role . ' as user_role', 'user_role.user_role_id', 'user.user_role_id')
            ->where('user.id', $relation_id)
            ->first();

        return view('customer.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerStatusUpdateRequest $request, string $id)
    {
        try {

            $user = User::find($id);
            $user->is_active = $request->get('status');
            $user->save();

            return redirect()->route('customer.index')->with('success_msg', 'Updated Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {

            $user = User::find($id);

            $customer = Customer::where('relation_id', $user->id)->first();

            $customer->delete();
            $user->delete();

            return redirect()->route('customer.index')->with('success_msg', 'Deleted Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
