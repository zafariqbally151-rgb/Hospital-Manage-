@extends('admin.layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Patient List</h5>
        <a href="{{ route('patient.create') }}" class="btn btn-primary btn-sm shadow">
        ➕ Add Patient
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th> 
                        <th>Gender</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                   @foreach ( $patientdata as $patientrecord)
                        <tr>
                            <td>{{$patientrecord->id}}</td>
                            <td>{{$patientrecord->name}}</td>
                            <td>{{$patientrecord->phone}}</td>
                            <td>{{$patientrecord->gender}}</td> 
                            <td>
                                @if($patientrecord->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif


                            </td>
                            
                            <td>
                                <a href="{{ route('patient.edit', $patientrecord->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('patient.delete',$patientrecord->id) }}"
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