<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Doctor;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        if(Auth::check() && Auth::user()->role=='User')
        {
            return view('user.user_pages.doctor');
        }
        else if(Auth::check()&& Auth::user()->role=='admin')
        {
            return view('admin.dashboard');
        }
        else
        {
            return redirect('/');
        }
           
        
    }
    public function index()
    {
        return view('user.layouts.index');
    }
    public function show()
    {
       
            $doctors = Doctor::all();
            //dd($doctor);
             return view('user.user_pages.doctor',compact('doctors'));
        
        
    }
}
