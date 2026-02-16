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
                  <div class="card-header"><div class="card-title">update Doctor</div></div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="POST" action="{{ route('doctor.update', $getdata->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <!--begin::Body-->
                    <div class="card-body">
                       
                        
                      
                      <div class="mb-3">
                        <label for="exampleInputPassword1" name="name" class="form-label">doctor_name</label>
                        <input type="text" class="form-control" value="{{ $getdata->doctor_name }}"  name="doctor_name" id="emailField"  />
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">doctor_image</label>
                        <input type="file" name="doctor_image" class="form-control" id="emailField"  />
                        <img src="{{ asset('uploads/doctors/'.$getdata->doctor_image) }}" height="40px" width="40px" alt="image">
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">Specialization</label>
                        <input type="text" name="specialization" value="{{$getdata->specialization  }}" class="form-control" id="exampleInputPassword1" />
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">phone_number</label>
                        <input type="number" name="phone_number" value="{{$getdata->phone_number  }}"  class="form-control" id="exampleInputPassword1" />
                      </div>
                       <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">doctor_room</label>
                        <input type="number" name="doctor_room" value="{{$getdata->doctor_room  }}"  class="form-control" id="exampleInputPassword1" />
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1"  class="form-label">
                            fee
                        </label>
                         <input type="number" name="fee" value="{{$getdata->fee  }}"  class="form-control" id="exampleInputPassword1" />
                      </div>
                      <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1"{{ $getdata->status=='1' ? 'selected' : '' }}>Active</option>
                            <option value="0"{{ $getdata->status=='0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                      </div>
                      
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">update</button>
                    </div>
                    <!--end::Footer-->
                  </form>
                  <!--end::Form-->
                </div>
                
              </div>
    



@endsection