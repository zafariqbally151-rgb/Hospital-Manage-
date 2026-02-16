@extends('admin.layouts.app')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="col-md-12">
                <!--begin::Quick Example-->
                <div class="card card-primary card-outline mb-3">
                  <!--begin::Header-->
                  <div class="card-header"><div class="card-title">Update Patient</div></div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="POST" action="{{ route('patient.update',$patientdata->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <!--begin::Body-->
                    <div class="card-body">

                      <div class="mb-3">
                        <label for="exampleInputPassword1" name="name" class="form-label">Name</label>
                        <input type="text" class="form-control" value="{{$patientdata->name }}"  name="name" id="emailField"  />
                      </div>
                        <div class="mb-3">
                            <label class="form-label">Doctor</label>
                            <select name="doctor_id" class="form-control">
                                <option value="">-- Select Doctor --</option>

                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}"
                                        {{ $patientdata->doctor_id == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->doctor_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div> 
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">phone</label>
                        <input type="number" name="phone" value="{{ $patientdata->phone }}" class="form-control" id="exampleInputPassword1" />
                      </div>
                      <div class="mb-3">
                        <label>Gender</label>
                        <select name="gender" class="form-control">
                            <option value="male" {{ $patientdata->gender=='male' ? 'selected' : '' }}>Male</option>
                            <option value="femail"{{ $patientdata->gender=='femail' ? 'selected' : '' }}>female</option>
                        </select>
                      </div>
                       
                     
                      <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1"{{ $patientdata->status=='1' ? 'selected' : '' }}>Active</option>
                            <option value="0"{{ $patientdata->status=='0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                      </div>
                      
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                    <!--end::Footer-->
                  </form>
                  <!--end::Form-->
                </div>
                
              </div>
    



@endsection