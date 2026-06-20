<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Treatment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payment = (new Payment())->getTable();
        $user = (new User())->getTable();
        $categories = (new Treatment())->getTable();
        $appointment = (new Appointment())->getTable();

        $query = DB::table($payment, 'payment')
            ->join($user . ' as user', 'user.id', '=', 'payment.user_id')
            ->join($appointment . ' as appointment', 'appointment.appointment_id', '=', 'payment.appointment_id')
            ->join($categories, 'appointment.treatment_id', '=', $categories . '.treatment_id')
            ->select('payment.*', 'user.name',  $categories . '.title as treatment_title', 'appointment.date as appointment_date', 'appointment.time as appointment_time');

        $currentUser = auth()->user();

        if ($currentUser->user_role_id == 1) {

            $listdata = $query->get();
        } elseif ($currentUser->user_role_id == 3) {

            $listdata = $query->where('user.id', $currentUser->id)->get();
        } else {

            $listdata = [];
        }

        return view('payment.index', compact('listdata'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $appointment_id = request()->query('appointment_id');

        $data = Appointment::find($appointment_id);
        $formattedTime = Carbon::parse($data->time)->format('H:i');
        $categories = Treatment::where('is_active', 1)->get();

        return view('payment.create', compact('data', 'formattedTime', 'categories'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {

            $lastInvoiceNo = Payment::max('invoice_no');
            $newInvoiceNo = ($lastInvoiceNo ?? 100099) + 1;

            $payment = new Payment();
            $payment->invoice_no = $newInvoiceNo;
            $payment->appointment_id = $request->get('appointment_id');
            $payment->price = $request->get('price');
            $payment->status = 1;
            $payment->user_id = $request->get('user_id');
            $payment->payment_type = $request->get('payment_type');
            $payment->admin_id = Auth::user()->id;
            $payment->save();

            $user = Appointment::find($request->get('appointment_id'));
            $user->status = 6;
            $user->save();

            return redirect()->route('payment.index')->with('success_msg', 'Created Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($payment_id)
    {
        $payment = (new Payment())->getTable();
        $appointment = (new Appointment())->getTable();
        $user = (new User())->getTable();
        $categoriesTable = (new Treatment())->getTable();

        $data = DB::table($payment, 'payment')
            ->join($user . ' as user', 'user.id', '=', 'payment.user_id')
            ->join($appointment . ' as appointment', 'appointment.appointment_id', '=', 'payment.appointment_id')
            ->join($user . ' as staff', 'staff.id', '=', 'appointment.assign_staff_id')
            ->join($categoriesTable, 'appointment.treatment_id', '=', $categoriesTable . '.treatment_id')
            ->select('payment.*', 'user.name as user_name', $categoriesTable . '.title as treatment_title', 'staff.name as staff_name', 'appointment.date as appointment_date', 'appointment.time as appointment_time')
            ->where('payment.payment_id', $payment_id)
            ->first();

        $formattedTime = Carbon::parse($data->appointment_time)->format('H:i');
        return view('payment.show', compact('data', 'formattedTime'));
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
