<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function create()
    {
         $departmentName = Department::with('doctor')->get();
       return view('doctor.create',compact('departmentName'));
    }
    public function store(Request $request)
    {
        
        $data = $request->validate([
            'doctor_name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'doctor_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'specialization'=>'required|string|max:100',
            'phone_number' => 'required|string|max:100',
            'doctor_room'=> 'required|integer',
            'fee' => 'required|numeric|min:0',
            'status' => 'required',

        ]);
       if ($request->hasFile('doctor_image')) {
            $imageName = time() . '.' . $request->doctor_image->extension(); 
            $request->doctor_image->move(public_path('uploads/doctors'), $imageName); 
            $data['doctor_image'] = $imageName; 
        }
        //dd($data);
        Doctor::create($data);

        return redirect()->back()->with('success', 'Doctor added successfully!');
        

    }
    public function index()
    {
       
        $doctor= Doctor::all();
    
        //dd($doctor);
       return view('doctor.index',compact('doctor')); 
    }
    public function edit($id)
    {
        $getdata = Doctor::findOrFail($id);
        //dd($getdata);
        return view('doctor.edit',compact('getdata')); 
    }
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'doctor_name' => 'required|string|max:255',
             'department_id' => 'required|exists:departments,id',
            'doctor_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'specialization' => 'required|string|max:100',
            'phone_number' => 'required|string|max:100',
            'doctor_room'=> 'required|integer',
            'fee' => 'required|numeric|min:0',
            'status' => 'required',
        ]);
        if ($request->hasFile('doctor_image')) {
            $imageName = time() . '.' . $request->doctor_image->extension(); 
            $request->doctor_image->move(public_path('uploads/doctors'), $imageName); 
            $data['doctor_image'] = $imageName; 
        }
        $doctor = Doctor::findOrFail($id); 
        $doctor->update($data); 
        return redirect()->back()->with('success', 'Doctor updated successfully!');
    }
    public function delete($id)
    {
        $doctor = Doctor::findOrFail($id);
        //dd($doctor);
        $doctor->delete();

        return redirect()->back()->with('success', 'Doctor deleted successfully');
    }
    public function list()
    {
        $appointments = Appointment::all();
        //dd($appointments);
        return view('doctor.list',compact('appointments'));
    }
    public function approved($id)
    {
        $data = Appointment::findOrFail($id); 

        $data->status = 'approved';
        $data->save();

        return back()->with('success','Appointment Status Approved Successfully');
    }
    public function cancel($id)
    {
        $data = Appointment::findOrFail($id);

        $data->status = 'cancelled';   
        $data->save();

        return back()->with('error','Appointment Status Cancelled Successfully');
    }
   

    
}
   
