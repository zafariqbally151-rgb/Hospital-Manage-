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
                  <div class="card-header"><div class="card-title">Add Doctor</div></div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="POST" action="{{ route('doctor.store') }}" enctype="multipart/form-data">
                    @csrf
                    <!--begin::Body-->
                    <div class="card-body">
                       
                        
                      
                      <div class="mb-3">
                        <label for="exampleInputPassword1" name="name" class="form-label">doctor_name</label>
                        <input type="text" class="form-control"  name="doctor_name" id="emailField"  />
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Department</label>
                        <select name="department_id" class="form-control">
                            <option value="">-- Select Department --</option>
                            @foreach($departmentName as $department)
                                <option value="{{ $department->id }}">
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">doctor_image</label>
                        <input type="file" name="doctor_image" class="form-control" id="emailField"  />
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">Specialization</label>
                        <input type="text" name="specialization" class="form-control" id="exampleInputPassword1" />
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">phone_number</label>
                        <input type="number" name="phone_number" class="form-control" id="exampleInputPassword1" />
                      </div>
                       <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">doctor_room</label>
                        <input type="number" name="doctor_room" class="form-control" id="exampleInputPassword1" />
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">
                            fee
                        </label>
                         <input type="number" name="fee" class="form-control" id="exampleInputPassword1" />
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