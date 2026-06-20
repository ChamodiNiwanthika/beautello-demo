<?php

namespace App\Http\Controllers;

use App\Models\SystemAdmin;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InactivesystemAdminController extends Controller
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
            ->where('user.is_active', 0)
            ->where('user.user_role_id', '!=', 3)
            ->get();

        return view('systemadmin.index', compact('listdata'));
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
