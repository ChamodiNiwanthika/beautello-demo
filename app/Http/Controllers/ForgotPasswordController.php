<?php

namespace App\Http\Controllers;

use App\Mail\ForgotPasswordEmail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function edit()
    {
        return view('forgotpassword.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = $request->get('email');

        try {
            $user = User::where('email', $email)->first();

            if (!$user) {
                return redirect()->back()->with('error_msg', 'No user found with this email');
            }

            $system_generated_pw = Str::random(8);
            $user->password = Hash::make($system_generated_pw);
            $user->save();

            Mail::to($user->email)->send(new ForgotPasswordEmail($user->name, $user->email, $system_generated_pw));

            return redirect()->route('login')->with('success_msg', 'Password sent successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
