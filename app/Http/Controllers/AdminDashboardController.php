<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Brand;
use App\Models\Payment;
use App\Models\Question;
use App\Models\Treatment;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $adminCount = User::where('user_role_id', 1)->where('is_active', 1)->count();
        $staffCount = User::where('user_role_id', 2)->where('is_active', 1)->count();
        $customerCount = User::where('user_role_id', 3)->where('is_active', 1)->count();
        $appointmentCount = Appointment::where('status', 0)->count();
        $brandCount = Brand::count();
        $servicesCount = Treatment::where('is_active', 1)->count();

        $chatCount = Question::where('admin_read', 1)->count();

        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();

        $monthlyIncomeCount = Payment::whereBetween('created_at', [$startDate, $endDate])->sum('price');


        return view('admindashboard.index', compact(
            'chatCount',
            'customerCount',
            'staffCount',
            'adminCount',
            'appointmentCount',
            'brandCount',
            'servicesCount',
            'monthlyIncomeCount'
        ));
    }
}
