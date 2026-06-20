<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterStoreRequest;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{

    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterStoreRequest $request)
    {
        try {

            $user = new User();
            $user->name = $request->get('name');
            $user->email = $request->get('email');
            $user->user_role_id = 3;
            $user->password = Hash::make($request->get('password'));
            $user->is_active = 1;

            $user->save();

            $customer = new Customer();
            $customer->contact_number = $request->get('contact_number');
            $customer->address = $request->get('address');
            $customer->relation_id = $user->id;
            $customer->save();

            return redirect()->route('login')->with('success_msg', 'Registered Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
