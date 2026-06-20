<?php

namespace App\Http\Controllers;

use App\Http\Requests\SystemAdminProfileUpdateRequest;
use App\Models\SystemAdmin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SystemAdminUpdateController extends Controller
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
    public function edit(string $id)
    {
        $admin = (new SystemAdmin())->getTable();
        $user = (new User())->getTable();

        $data = DB::table($user, 'user')
            ->join($admin . ' as admin', 'admin.relation_id', 'user.id')
            ->where('user.id', $id)
            ->first();

        return view('update_systemadmin.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SystemAdminProfileUpdateRequest $request, string $id)
    {
        try {

            $user = User::find($id);
            $user->name = $request->get('name');
            $user->save();

            $admin = SystemAdmin::where('relation_id', $user->id)->first();

            $admin->user_nic = $request->get('user_nic');
            $admin->contact_number = $request->get('contact_number');
            $admin->address = $request->get('address');
            $admin->save();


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
