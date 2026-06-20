<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminAppointmentController;
use App\Http\Controllers\AdminChatController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\AdvertisementViewController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AssignStaffController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvilableStockController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ChangeAdminPasswordController;
use App\Http\Controllers\ChangeCustomerPasswordController;
use App\Http\Controllers\ChangeStaffPasswordController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerReportController;
use App\Http\Controllers\CustomerUpdateController;
use App\Http\Controllers\DashboardsController;
use App\Http\Controllers\FeedbackAdminController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\FeedbackStaffController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\GuestTreatmentViewController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InactiveCustomerController;
use App\Http\Controllers\InactivesystemAdminController;
use App\Http\Controllers\InactiveTreatmentController;
use App\Http\Controllers\IncomeReportController;
use App\Http\Controllers\OutStockController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PopularityReportController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\StaffUpdateController;
use App\Http\Controllers\SystemAdminController;
use App\Http\Controllers\SystemAdminUpdateController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\TreatmentViewontroller;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\StaffAppointmentController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UsedBrandController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register/store', [RegisterController::class, 'store'])->name('register.store');
Route::get('/about', [AboutController::class, 'index'])->name('about_us');
Route::get('/forgotpassword', [ForgotPasswordController::class, 'edit'])->name('forgotpassword');
Route::post('/forgotpassword', [ForgotPasswordController::class, 'update'])->name('forgotpassword.update');

Route::get('/guest_treatment_view', [GuestTreatmentViewController::class, 'index'])
    ->name('guest_treatment_view.index');

Route::group(['middleware' => 'auth.role_id:3'], function () {
    Route::resource('update_customer', CustomerUpdateController::class);
    Route::resource('advertisement_view', AdvertisementViewController::class);
    Route::resource('treatment_view', TreatmentViewontroller::class);
    Route::resource('change_customer_password', ChangeCustomerPasswordController::class);
    Route::resource('appointment', AppointmentController::class);
    Route::resource('feedback', FeedbackController::class);
    Route::resource('customer_chat', ChatController::class)->only(['create', 'store']);
    Route::post('update_user_read_status', [ChatController::class, 'updateUserReadStatus'])->name('update_user_read_status');
    Route::get('/getPrice', [PriceController::class, 'getPrice']);
    Route::get('/appointments/available-times', [AppointmentController::class, 'getAvailableTimeSlots']);
    Route::resource('used_brand', UsedBrandController::class);
});

Route::group(['middleware' => ['auth']], function () {
    // Route::get('/', [DashboardsController::class, 'index'])->name('maindashboard');
});

Route::group(['middleware' => 'auth.role_id:2'], function () {
    Route::resource('update_staff', StaffUpdateController::class);
    Route::resource('change_staff_password', ChangeStaffPasswordController::class);
    Route::resource('staff_appointment', StaffAppointmentController::class);
    Route::put('/appointments/{id}/done', '\App\Http\Controllers\StaffAppointmentController@updateStatus')->name('appointments.done');
    Route::resource('feedback_staff', FeedbackStaffController::class);
});

Route::group(['middleware' => 'auth.role_id:1'], function () {
    Route::resource('customer', CustomerController::class);
    Route::resource('inactive_customer', InactiveCustomerController::class);
    Route::resource('systemadmin', SystemAdminController::class);
    Route::resource('update_systemadmin', SystemAdminUpdateController::class);
    Route::resource('inactive_systemadmin', InactivesystemAdminController::class);
    Route::resource('admindashboard', AdminDashboardController::class);
    Route::resource('advertisement', AdvertisementController::class);
    Route::resource('treatment', TreatmentController::class);
    Route::resource('inactive_treatment', InactiveTreatmentController::class);
    Route::resource('change_admin_password', ChangeAdminPasswordController::class);
    Route::resource('admin_appointment', AdminAppointmentController::class);
    Route::resource('feedback_admin', FeedbackAdminController::class);
    Route::resource('admin_chat', AdminChatController::class)->only(['index', 'create', 'store']);
    Route::put('admin_chat/{chat_id}/update-read', [AdminChatController::class, 'updateRead'])->name('admin_chat.update_read');
    Route::resource('stock', StockController::class);
    Route::resource('out_stock', OutStockController::class);
    Route::resource('brand', BrandController::class);
    Route::resource('annual_income', IncomeReportController::class);
    Route::resource('treatment_popularity', PopularityReportController::class);
    Route::resource('annual_customer', CustomerReportController::class);
    Route::resource('appoinment_approve', AssignStaffController::class);
    Route::put('/appointments/{id}/no-show', '\App\Http\Controllers\AdminAppointmentController@updateStatus')->name('appointments.no-show');
});

Route::group(['middleware' => 'auth.role_id:1||3'], function () {
    Route::resource('payment', PaymentController::class);;
    Route::get('payment/{payment_id}', 'PaymentController@show')->name('payment.show');
});

Route::group(['middleware' => 'auth.role_id:1||2'], function () {
    Route::resource('avilable_stock', AvilableStockController::class);
});
