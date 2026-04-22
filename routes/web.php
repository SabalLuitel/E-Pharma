<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\EsewaPaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\AddToCartController;
use App\Http\Controllers\Frontend\AppointmentController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\DepartmentController;
use App\Http\Controllers\Frontend\DoctorController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PdfController;

// use App\Http\Controllers\admin\AboutController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/cart', [AddToCartController::class, 'index'])->name('cart');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/download/{id}', [PdfController::class, 'index'])->middleware('auth')->name('download');
Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/appointment', [AppointmentController::class, 'index']);
Route::post('/appointment/createAppointment', [AppointmentController::class, 'createAppointment'])->name('appointment.createAppointment');
Route::get('/appointment/cancel/{id}', [AppointmentController::class, 'cancel'])->name('appointment.cancel');
Route::get('/contact', [ContactController::class, 'index']);
Route::get('/doctor', [DoctorController::class, 'index']);
Route::get('/department', [DepartmentController::class, 'index']);
Route::post('/carts', [CartController::class, 'index'])->name('carts.store');
Route::delete('/carts/{id}', [CartController::class, 'destroy'])->name('carts.destroy');
//User Profile
Route::get('profile/accountDetails', [ProfileController::class, 'showAccountDetails'])->middleware('auth');
// esewa stuff
Route::post('esewa/pay', [EsewaPaymentController::class, 'pay'])->name('esewa.pay');
Route::get('esewa/check', [EsewaPaymentController::class, 'check'])->name('esewa.check');
Route::get('payment-success', [EsewaPaymentController::class, 'paySuccess'])->name('payment-success');
Route::get('payment-failed', [EsewaPaymentController::class, 'payFailed'])->name('payment-failed');
// esewa stuff


Route::middleware(['auth'])->group(function () {
    Route::resource('/fileManager', 'App\Http\Controllers\FilesController');
});

Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {
    // Route::resource('dashboard', 'App\Http\Controllers\AdminController');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard.index');
    // Route::post('/submit-appointment', 'AppointmentController@submitAppointment')->name('submit-appointment');

    Route::resource('about', 'App\Http\Controllers\AboutController');
    Route::resource('department', 'App\Http\Controllers\DepartmentController');
    Route::resource('labtechnician', 'App\Http\Controllers\LabtechnicianController');
    Route::resource('doctor', 'App\Http\Controllers\DoctorController');
    Route::resource('appointment', 'App\Http\Controllers\AppointmentController')->names([
        'index' => 'admin.appointment.index',
        'create' => 'admin.appointment.create',
        'store' => 'admin.appointment.store',
        'show' => 'admin.appointment.show',
        'edit' => 'admin.appointment.edit',
        'update' => 'admin.appointment.update',
        'destroy' => 'admin.appointment.destroy',
    ]);
    Route::get('appointment/{id}/approve', 'App\Http\Controllers\AppointmentController@approve')->name('appointment.approve');
    Route::get('appointment/{id}/reject', 'App\Http\Controllers\AppointmentController@reject')->name('appointment.reject');

    Route::resource('patient', 'App\Http\Controllers\PatientController');
});

Route::prefix('doctor')->middleware(['auth', 'isDoctor'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DoctorController::class, 'viewDashboard'])->name('doctor.dashboard');
    Route::resource('appointment', 'App\Http\Controllers\AppointmentController')->names([
        'index' => 'doctor.appointment.index',
        'create' => 'doctor.appointment.create',
        'store' => 'doctor.appointment.store',
        'show' => 'doctor.appointment.show',
        'edit' => 'doctor.appointment.edit',
        'update' => 'doctor.appointment.update',
        'destroy' => 'doctor.appointment.destroy',
    ]);
    Route::resource('prescription', 'App\Http\Controllers\PrescriptionController');
    Route::get('/prescriptions/manage/{id}', ['App\Http\Controllers\PrescriptionController', 'manage'])->name('prescription.manage');

    // Route::resource('appointment', 'App\Http\Controllers\AppointmentController');
    Route::resource('testreportdoc', 'App\Http\Controllers\TestReportDocController');
});


Route::prefix('labtechnician')->middleware(['auth', 'isLabtechnician'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\LabtechnicianController::class, 'viewDashboard'])->name('labtechnician.dashboard');
    Route::resource('testreport', 'App\Http\Controllers\testreportController');
    Route::get('/testreports/manage/{id}', ['App\Http\Controllers\TestreportController', 'manage'])->name('testreport.manage');
});
Route::prefix('medic')->middleware(['auth', 'isMedic'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\MedicineController::class, 'viewDashboard'])->name('medic.dashboard');
    Route::resource('medicine', 'App\Http\Controllers\MedicineController');
    Route::resource('orders', 'App\Http\Controllers\OrderController');
    Route::get('/medicine/manage/{id}', ['App\Http\Controllers\MedicineController', 'medicine'])->name('medicine.manage');
    Route::get('/stock-low', [MedicineController::class, 'StockLowindex'])->name('stock.low.index');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
