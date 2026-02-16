@extends('admin.layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
<div class="card">
    {{-- <div class="card-header">
        <h5 class="mb-0">Doctor List</h5>
        <a href="{{ route('doctor.create') }}" class="btn btn-primary btn-sm shadow">
        ➕ Add Doctor
        </a>
    </div> --}}

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Customer_Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Doctor_Name</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Cancel Appointment</th>
                    </tr>
                </thead>

                <tbody>
                   @foreach ( $appointments as $record)
                        <tr>
                            
                            <td>{{$record->name}}</td>
                            <td>{{$record->email}}</td>
                            <td>{{$record->phone}}</td>
                            <td>{{$record->doctor}}</td>
                            <td>{{$record->appointment_date}}</td>
                            <td>{{$record->message}}</td>
                            <td>
                                @if($record->status == 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2rounded-pill">
                                        {{ $record->status }}
                                    </span>

                                @elseif($record->status == 'approved')
                                    <span class="badge bg-success px-3 py-2 rounded-pill">
                                        {{ $record->status }}
                                    </span>

                                @elseif($record->status == 'cancelled')
                                    <span class="badge bg-danger px-3 py-2 rounded-pill">
                                        {{ $record->status }}
                                    </span>
                                @endif
                            </td>
                            
                            <td>
                                <a href="{{ route('appointment.aproved',$record->id) }}" class="badge bg-success px-3 py-2 rounded-pill"onclick="return confirm('Are you sure?')">
                                    Approved
                                </a>

                                <form action="{{ route('appointment.cancelled',$record->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="badge bg-danger px-3 py-2 rounded-pill"
                                            onclick="return confirm('Are you sure?')">
                                        Cancel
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