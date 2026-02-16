@extends('admin.layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Department List</h5>
        <a href="{{ route('department.create') }}" class="btn btn-primary btn-sm shadow">
        ➕ Add Department
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Department_Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                   @foreach ( $departmentdara as $departmentrecord)
                       
                   
                        <tr>
                            <td>{{$departmentrecord->id}}</td>
                            <td>{{$departmentrecord->name}}</td>
                            <td>{{$departmentrecord->description}}</td>
                            <td>
                                @if($departmentrecord->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif


                            </td>
                            
                            <td>
                                <a href="{{ route('department.edit',$departmentrecord->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('department.delete',$departmentrecord->id) }}"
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