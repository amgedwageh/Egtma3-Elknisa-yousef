<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\pointsTypeController;
use App\Http\Controllers\userPointsController;
use App\Http\Controllers\Points;
use App\Http\Controllers\PointAssignmentController;

Route::middleware(['auth.check'])->group(function ()
{
    Route::get('/home', [MyController::class, 'index'])->name('home');
    Route::get('/', [MyController::class, 'index']);
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    //////////////////
    Route::get('/pointsType', [pointsTypeController::class, 'index'])->name('pointsType.index');
    Route::get('/points-type/create', [pointsTypeController::class, 'create'])->name('pointsType.create');
    Route::post('/pointsType/add', [pointsTypeController::class, 'store'])->name('pointsType.store');
    //my points
    Route::get('/userPoints', [userPointsController::class, 'index'])->name('userPoints.index');
    //User Points
    Route::get('/user-points', [Points::class, 'index'])->name('Points.index');
    Route::post('/user-points/show', [Points::class, 'show'])->name('Points.show');
    //////////////////
    // Show form
    Route::get('/assign-points', [PointAssignmentController::class, 'create'])->name('points.assign');
    // Handle submission
    Route::post('/assign-points', [PointAssignmentController::class, 'store'])->name('points.assign.store');

});

Route::get('/not_found', [MyController::class, 'not_found']);


Route::get('/register', [AuthController::class, 'showform']);
Route::post('/register', [AuthController::class, 'register'])->name('external.register');


Route::get('/login', [AuthController::class, 'login'])->name('showlogin');
Route::post('/sublogin', [AuthController::class, 'sublogin'])->name('external.login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

