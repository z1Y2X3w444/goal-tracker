<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoalController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// ================== WELCOME ==================
Route::get('/', function () {
    return view('welcome');
});

// ================== LOGIN ==================
Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function (Request $request) {

    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        session([
            'login' => true,
            'user_id' => $user->id
        ]);
        return redirect('/dashboard');
    }

    return back()->withErrors(['login' => 'Email atau password salah']);
});

// ================== LOGOUT ==================
Route::get('/logout', function () {
    session()->flush();
    return redirect('/login');
});

// ================== REGISTER ==================
Route::get('/register', function () {
    return view('register');
});

Route::post('/register', function (Request $request) {

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password)
    ]);

    return redirect('/login')->with('success', 'Register berhasil!');
});

// ================== PROTECT (SEMUA HARUS LOGIN) ==================
function cekLogin() {
    if (!session('login')) {
        return redirect('/login')->send();
    }
}

// ================== DASHBOARD ==================
Route::get('/dashboard', function () {
    cekLogin();
    return app(GoalController::class)->index();
});

// ================== GOALS ==================
Route::get('/goals', function () {
    cekLogin();
    return app(GoalController::class)->goals();
});

// ================== INFO ==================
Route::get('/info', function () {
    cekLogin();
    return app(GoalController::class)->info();
});

// ================== PROGRESS ==================
Route::get('/progress', function () {
    cekLogin();
    return app(GoalController::class)->progress();
});

// ================== PROFILE ==================
Route::get('/profile', function () {
    cekLogin();
    return app(GoalController::class)->profile();
});

Route::get('/profile/edit', function () {
    cekLogin();
    return app(GoalController::class)->editProfile();
});

Route::post('/profile/update', function (Request $request) {
    cekLogin();
    return app(GoalController::class)->updateProfile($request);
});

// ================== GOAL CRUD (🔥 INI YANG TADI ILANG) ==================
Route::get('/goal/create', function () {
    cekLogin();
    return app(GoalController::class)->create();
});

Route::post('/goal/store', function (Request $request) {
    cekLogin();
    return app(GoalController::class)->store($request);
});

Route::get('/goal/edit/{id}', function ($id) {
    cekLogin();
    return app(GoalController::class)->edit($id);
});

Route::post('/goal/update/{id}', function (Request $request, $id) {
    cekLogin();
    return app(GoalController::class)->update($request, $id);
});

Route::get('/goal/delete/{id}', function ($id) {
    cekLogin();
    return app(GoalController::class)->delete($id);
});