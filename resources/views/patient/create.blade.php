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
                  <div class="card-header"><div class="card-title">Add Patient</div></div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="POST" action="{{ route('patient.store') }}" enctype="multipart/form-data">
                    @csrf
                    <!--begin::Body-->
                    <div class="card-body">

                      <div class="mb-3">
                        <label for="exampleInputPassword1" name="name" class="form-label">Name</label>
                        <input type="text" class="form-control"  name="name" id="emailField"  />
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Doctor</label>
                        <select name="doctor_id" class="form-control">
                            <option value="">-- Select Doctor --</option>
                            @foreach($getdoctor as $doctorName)
                                <option value="{{ $doctorName->id }}">
                                    {{ $doctorName->doctor_name }}
                                </option>
                            @endforeach
                        </select>
                      </div>
                      
                      
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">phone</label>
                        <input type="number" name="phone" class="form-control" id="exampleInputPassword1" />
                      </div>
                      <div class="mb-3">
                        <label>Gender</label>
                        <select name="gender" class="form-control">
                            <option value="male">Male</option>
                            <option value="femail">female</option>
                        </select>
                      </div>
                       
                     
                      <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                      </div>
                      
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    <!--end::Footer-->
                  </form>
                  <!--end::Form-->
                </div>
                
              </div>
    



@endsection