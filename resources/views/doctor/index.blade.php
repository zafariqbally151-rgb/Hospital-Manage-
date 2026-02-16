@extends('admin.layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Doctor List</h5>
        <a href="{{ route('doctor.create') }}" class="btn btn-primary btn-sm shadow">
        ➕ Add Doctor
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Doctor_Name</th>
                        <th>Doctor_Image</th>
                        <th>Specialization</th>
                        <th>Phone_Number</th>
                        <th>Doctor_Room</th>
                        <th>Fee</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                   @foreach ( $doctor as $doctorrecord)
                       
                   
                        <tr>
                            <td>{{$doctorrecord->id}}</td>
                            <td>{{$doctorrecord->doctor_name}}</td>
                            <td>
                                <img src="{{ asset('uploads/doctors/' . $doctorrecord->doctor_image) }}"
                                    width="50"
                                    height="50"
                                    style="object-fit: cover; border-radius: 5px;">
                            </td>
                            <td>{{$doctorrecord->specialization}}</td>
                            <td>{{$doctorrecord->phone_number}}</td>
                            <td>{{$doctorrecord->doctor_room}}</td>
                            <td>{{$doctorrecord->fee}}</td>
                            
                            
                            <td>
                                @if($doctorrecord->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif


                            </td>
                            
                            <td>
                                <a href="{{ route('doctor.edit',$doctorrecord->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('doctor.delete',$doctorrecord->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                   @endforeach  
                       
                    
                </tbody>
            </table>
        </div>
    </div>
</div>



@endsection