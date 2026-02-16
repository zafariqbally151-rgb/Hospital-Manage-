@extends('user.layouts.app')

@section('content')
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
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
                        <th>Doctor_Name</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Cancel Appointment</th>
                    </tr>
                </thead>

                <tbody>
                   @foreach ( $appointments as $appointmentrecord)
                        <tr>
                            
                            <td>{{$appointmentrecord->name}}</td>
                            <td>{{$appointmentrecord->appointment_date}}</td>
                            <td>{{$appointmentrecord->message}}</td>
                            
                           
                            
                            
                            <td>
                                @if($appointmentrecord->status == 'pending')
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"> pending</span>

                                 @elseif($appointmentrecord->status == 'approved')
                                        <span class="badge bg-success px-3 py-2 rounded-pill">Approved</span>

                                 @elseif($appointmentrecord->status == 'cancelled')
                                        <span class="badge bg-danger px-3 py-2 rounded-pill">Cancelled</span>
                                    @endif
                            </td>
                            
                            <td>
                                <a href="{{ route('appointment.cancel',$appointmentrecord->id) }}" class="badge bg-danger px-3 py-2 rounded-pill"onclick="return confirm('Are you sure?')">
                                    Cancel
                                </a>

                                {{-- <form action="#"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form> --}}
                            </td>
                        </tr>
                   @endforeach  
                       
                    
                </tbody>
            </table>
        </div>
    </div>
</div>



@endsection