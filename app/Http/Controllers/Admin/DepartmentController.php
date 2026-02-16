<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function create()
    {
         
        return view('department.create');
    }
    public function store(Request $request)
    {
        $data =$request->validate([
            'name'=>'required|string|max:255',
            'description' =>'required|string|max:500',
            'status' => 'required',
        ]);
        Department::create($data);

        return redirect()->back()->with('success', 'Department added successfully!');
    }
    public function index()
    {
        $departmentdara = Department::all();
       // dd($departmentdara);
        return view('department.index',compact('departmentdara'));

    }
    public function edit($id)
    {
        $fetchdata = Department::find($id);
        //dd($fetchdata);
        return view('department.edit',compact('fetchdata'));
    }
    public function update(Request $request, $id)
    {
        $data =$request->validate([
            'name'=>'required|string|max:255',
            'description' =>'required|string|max:500',
            'status' => 'required',
        ]);
        $department = Department::findOrFail($id);
        // dd($department);
        $department->update($data);
        

        return redirect()->back()->with('success', 'DepartmentRecord update successfully!');
    }
    public function destroy($id)
    {
         $getdata = Department::findOrFail($id);
         //dd($getdata);
         $getdata->delete();
         return redirect()->back()->with('success','DepartmentRecord Delete successfully!');
    }

}

