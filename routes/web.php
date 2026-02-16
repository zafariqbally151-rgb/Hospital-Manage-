<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class , 'index'])->name('user.index'); 
Route::get('/doctor', [UserController::class , 'show'])->name('user.doctor'); 
Route::get('/appointment/create',[AppointmentController::class,'create'])->middleware(['auth', 'verified'])->name('appointment.create');
Route::post('/appointment/store',[AppointmentController::class,'store'])->middleware(['auth', 'verified'])->name('appointment.store');
Route::get('/appointment/list',[AppointmentController::class,'index'])->middleware(['auth', 'verified'])->name('appointment.index');
Route::delete('/appointment/cencel/{id}',[AppointmentController::class,'appoint_cancel'])->middleware(['auth', 'verified'])->name('appointment.cancel');
// Route::get('/appointment/list',[AdminController::class,'list'])->middleware(['auth','verified'])->name('appointment.list');
    


Route::get('/dashboard',[UserController::class,'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth','admin')->group(function(){
    //doctor route
    Route::get('/create',[AdminController::class,'create'])->middleware(['auth', 'verified'])->name('doctor.create');
    Route::post('/store',[AdminController::class,'store'])->middleware(['auth','verified'])->name('doctor.store');
    Route::get('/list',[AdminController::class,'index'])->middleware(['auth','verified'])->name('doctor.index');
    Route::get('/edit/{id}',[AdminController::class,'edit'])->middleware(['auth','verified'])->name('doctor.edit');
    Route::put('/update/{id}',[AdminController::class,'update'])->middleware(['auth','verified'])->name('doctor.update');
    Route::delete('/delete/{id}', [AdminController::class, 'delete'])->middleware(['auth','verified'])->name('doctor.delete');
    //appointments approved route
    Route::get('/admin/appointment/list',[AdminController::class,'list'])->middleware(['auth','verified'])->name('admin.appointment.list');
     Route::get('/appointment/aproved{id}',[AdminController::class,'approved'])->middleware(['auth','verified'])->name('appointment.aproved');
     Route::delete('/appointment/cancel{id}',[AdminController::class,'cancel'])->middleware(['auth','verified'])->name('appointment.cancelled');
    
     //department  route
    Route::get('/department/create',[DepartmentController::class,'create'])->middleware(['auth', 'verified'])->name('department.create');
    Route::post('/department/store',[DepartmentController::class,'store'])->middleware(['auth', 'verified'])->name('department.store');
    Route::get('/department/list',[DepartmentController::class,'index'])->middleware(['auth', 'verified'])->name('department.index');
    Route::get('/department/edit{id}',[DepartmentController::class,'edit'])->middleware(['auth', 'verified'])->name('department.edit');
    Route::put('/department/update/{id}',[DepartmentController::class,'update'])->middleware(['auth','verified'])->name('department.update');
    Route::delete('/department/delete/{id}',[DepartmentController::class,'destroy'])->middleware(['auth','verified'])->name('department.delete');
    
    //patient route
     Route::get('/patient/create',[PatientController::class,'create'])->middleware(['auth', 'verified'])->name('patient.create');
     Route::post('/patient/store',[PatientController::class,'store'])->middleware(['auth', 'verified'])->name('patient.store');
     Route::get('patient/list',[PatientController::class,'index'])->middleware(['auth','verified'])->name('patient.index');
    Route::get('patient/edit/{id}',[PatientController::class,'edit'])->middleware(['auth','verified'])->name('patient.edit');
    Route::put('patient/update/{id}',[PatientController::class,'update'])->middleware(['auth','verified'])->name('patient.update');
    Route::delete('patient/delete/{id}', [PatientController::class, 'delete'])->middleware(['auth','verified'])->name('patient.delete');
    //appointment route
    //  Route::get('/appointment/create',[AppointmentController::class,'create'])->middleware(['auth', 'verified'])->name('appointment.create');

});
// Route::middleware('auth','admin')->group(function(){
//     Route::get('/create',[DepartmentController::class,'create'])->middleware(['auth', 'verified'])->name('department.create');

// });









Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
