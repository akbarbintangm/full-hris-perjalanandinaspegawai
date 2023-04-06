<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\MasterLocationController;
use App\Http\Controllers\MasterEmployeeController;
use App\Http\Controllers\MasterReferenceController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\ApprovalServicesController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/reset', function() {
    $status1 = Artisan::call('route:clear');
    $status2 = Artisan::call('config:clear');
    $status3 = Artisan::call('cache:clear');
    $status4 = Artisan::call('view:clear');
    $status5 = Artisan::call('optimize:clear');
    return redirect()
        ->back()
        ->with('info', 'Data Cache telah dibersihkan.');
});

Auth::routes();
/* Login & Logout */
Route::controller(LoginController::class)->group(function () {
    Route::get('/auth-login', 'index')
        ->name('auth-login')
        ->middleware('guest');
    Route::post('/auth-login', 'login')->name('auth-login');
    Route::get('/auth-logout', 'logout')->name('auth-logout');
    // Route::get('/reset-auth-logout', 'password_reset_logout')->name('reset-auth-logout');
});
/* Register */
/* Route::controller(RegisterController::class)->group(function () {
    Route::get('/auth-register', 'index')
        ->name('auth-register')
        ->middleware('guest');
    Route::post('/auth-register', 'register')->name('auth-register');
}); */
// Route::middleware(['auth'])->group(function () {
    /* Home */
    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'index')->name('home');
        Route::get('/dashboard', 'index')->name('dashboard');
    });
    /* Log Activity */
    Route::controller(HistoryController::class)->group(function () {
        Route::get('/notifications', 'notifications')->name('notifications');
        Route::get('/notifications/get', 'get_notifications')->name('get-notifications');
    });
    /* Master Location */
    Route::controller(MasterLocationController::class)->group(function () {
        Route::get('/location', 'index')->name('locations');
        Route::get('/location/all', 'all_location')->name('all-locations');
        Route::get('/location/add', 'add_location')->name('add-locations');
        Route::get('/location/fetch/{id}', 'fetch_location')->name('fetch-locations');
        Route::get('/location/update/{id}', 'update_location')->name('update-locations');
        Route::get('/location/delete/{id}', 'delete_location')->name('delete-locations');
    });
    /* Master Employee */
    Route::controller(MasterEmployeeController::class)->group(function () {
        Route::get('/employee', 'index')->name('employees');
        Route::get('/employee/all', 'all_employee')->name('all-employees');
        Route::get('/employee/add', 'add_employee')->name('add-employees');
        Route::get('/employee/fetch/{id}', 'fetch_employee')->name('fetch-employees');
        Route::get('/employee/update/{id}', 'update_employee')->name('update-employees');
        Route::get('/employee/delete/{id}', 'delete_employee')->name('delete-employees');
    });
    /* Master Reference */
    Route::controller(MasterReferenceController::class)->group(function () {
        Route::get('/reference', 'index')->name('references');
        Route::get('/reference/all', 'all_reference')->name('all-references');
        Route::get('/reference/add', 'add_reference')->name('add-references');
        Route::get('/reference/fetch/{id}', 'fetch_reference')->name('fetch-references');
        Route::get('/reference/update/{id}', 'update_reference')->name('update-references');
        Route::get('/reference/delete/{id}', 'delete_reference')->name('delete-references');
    });
    /* Services / Dinas */
    Route::controller(ServicesController::class)->group(function () {
        Route::get('/perdinasan', 'index')->name('perdinasan');
        Route::get('/perdinasan/all', 'all_perdinasan')->name('all-perdinasan');
        Route::get('/perdinasan/count', 'count_perdinasan')->name('count-perdinasan');
        Route::get('/perdinasan/city', 'city_perdinasan')->name('city-perdinasan');
        Route::get('/perdinasan/staff', 'staff_perdinasan')->name('staff-perdinasan');
        Route::get('/perdinasan/add', 'add_perdinasan')->name('add-perdinasan');
        Route::get('/perdinasan/fetch/{id}', 'fetch_perdinasan')->name('fetch-perdinasan');
        Route::get('/perdinasan/update/{id}', 'update_perdinasan')->name('update-perdinasan');
        Route::get('/perdinasan/delete/{id}', 'delete_perdinasan')->name('delete-perdinasan');
    });
    /* Approval Services / Approval Dinas */
    Route::controller(ApprovalServicesController::class)->group(function () {
        Route::get('/perdinasan/approval', 'index')->name('approval-perdinasan');
        Route::get('/perdinasan/approval/all', 'all_approval_perdinasan')->name('all-approval-perdinasan');
        Route::get('/perdinasan/approval/count', 'count_approval_perdinasan')->name('count-approval-perdinasan');
        Route::get('/perdinasan/approval/fetch/{id}', 'fetch_approval_perdinasan')->name('fetch-approval-perdinasan');
        Route::get('/perdinasan/approval/action/{id}', 'action_approval_perdinasan')->name('action-approval-perdinasan');
    });
// });
