<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminStatusUpdateRequest;
use App\Http\Requests\SystemAdminStoreRequest;
use App\Mail\AdminPasswordEmail;
use App\Models\SystemAdmin;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SystemAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = (new SystemAdmin())->getTable();
        $user = (new User())->getTable();
        $user_role = (new UserRole())->getTable();
        $listdata = DB::table($user, 'user')
            ->join($admin . ' as admin', 'admin.relation_id', 'user.id')
            ->join($user_role . ' as user_role', 'user_role.user_role_id', 'user.user_role_id')
            ->where('user.is_active', 1)
            ->where('user.user_role_id', '!=', 3)
            ->get();

        return view('systemadmin.index', compact('listdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user_roles = UserRole::whereIn('user_role_id', [1, 2])->get();
        return view('systemadmin.create', compact('user_roles'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(SystemAdminStoreRequest $request)
    {
        try {

            $user = new User();
            $user->name = $request->get('name');
            $user->email = $request->get('email');
            $user->user_role_id = $request->get('user_role');
            $system_generated_pw = Str::random(8);
            $user->password = Hash::make($system_generated_pw);
            $user->is_active = 1;
            $user->save();

            $admin = new SystemAdmin();
            $admin->created_by = Auth::user()->id;
            $admin->relation_id = $user->id;
            $admin->save();
            Mail::to($user->email)->send(new AdminPasswordEmail($user->name, $user->email, $system_generated_pw));

            return redirect()->route('systemadmin.index')->with('success_msg', 'Created Successfully');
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
    public function edit(string $relation_id)
    {
        $admin = (new SystemAdmin())->getTable();
        $user = (new User())->getTable();
        $user_role = (new UserRole())->getTable();
        $data = DB::table($user, 'user')
            ->join($admin . ' as admin', 'admin.relation_id', 'user.id')
            ->join($user_role . ' as user_role', 'user_role.user_role_id', 'user.user_role_id')
            ->where('user.id', $relation_id)
            ->first();

        return view('systemadmin.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminStatusUpdateRequest $request, string $id)
    {
        try {

            $user = User::find($id);
            $user->is_active = $request->get('status');
            $user->save();

            return redirect()->route('systemadmin.index')->with('success_msg', 'Updated Successfully');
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
            $systemAdmin = SystemAdmin::where('relation_id', $user->id)->first();

            $systemAdmin->delete();
            $user->delete();

            return redirect()->route('systemadmin.index')->with('success_msg', 'Deleted Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
