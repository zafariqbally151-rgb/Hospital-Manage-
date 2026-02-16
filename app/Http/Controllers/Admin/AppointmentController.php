<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create()
    {
        $doctors = Doctor::all();
        //dd($doctors);
        return view('appointment.create',compact('doctors'));
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'date' => 'required',
            'time' => 'required',
            'doctor' => 'required|exists:doctors,doctor_name', 
            'phone' => 'required|string|max:15',
            'message' => 'nullable|string|max:1000',
            
                
        ]);
          // dd ($data);
        Appointment::create([
            'name' => $request->name,
            'email' => $request->email,
            'appointment_date' => $request->date,
            'appointment_time' => $request->time,
            'doctor' => $request->doctor,
            'phone' => $request->phone,
            'message' => $request->message,
            'status' => 'pending',
            'user_id' => Auth::id(),
            
        ]);
        return redirect()->route('appointment.index')->with('success', 'Appointment booked successfully!');
    }
    public function index(){
        $appointments = Appointment::where('user_id', Auth::id())->get();
        //dd($appointment);
        return view('appointment.index',compact('appointments'));

    }
    public function appoint_cancel($id)
    {
       $appointment = Appointment::findOrFail($id);
       //dd($appointment);
        $appointment->status = 'cancelled';
        $appointment->save();   

        return redirect()->back()->with('error','Appointment Cancelled Successfully');
    }

    

}
    

