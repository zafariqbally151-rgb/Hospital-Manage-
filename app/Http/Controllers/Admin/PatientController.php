<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function create()
    {
        $getdoctor =Doctor::with('patients')->get();
        //dd($getdoctor); 
    return view('patient.create',compact('getdoctor'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'doctor_id' => 'required|exists:doctors,id',
            'phone' => 'required|string',
            'gender' => 'required',
            'status' => 'required',

        ]);
       
       // dd($data);
        Patient::create($data);

        return redirect()->back()->with('success', 'Patient added successfully!');
    }
    public function index()
    {
        $patientdata = Patient::all();
        //dd($patientdata);
        return view('patient.index',compact('patientdata'));
    }
    public function edit($id)
    {
        $patientdata = Patient::findOrFail($id);
        $doctors = Doctor::all();

        //dd($patientdata);
        return view('patient.edit',compact('patientdata','doctors'));
    }
    public function update(Request $request ,$id)
    {
     $data = $request->validate([
            'name' => 'required|string|max:255',
            'doctor_id' => 'required|exists:doctors,id',
            'phone' => 'required|string',
            'gender' => 'required',
            'status' => 'required',

        ]);
       
        //dd($data);
        $patient = Patient::findOrFail($id); 
        $patient->update($data); 
    

        return redirect()->back()->with('success', 'Patient update successfully!');
    }
    public function delete($id)
    {
        $patient = Patient::findOrFail($id);
       // dd($patient);
        $patient->delete();
        return redirect()->back()->with('success','Patient deleted successfully');

    }
}
