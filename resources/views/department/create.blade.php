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
                  <div class="card-header"><div class="card-title">Add Department</div></div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="POST" action="{{ route('department.store') }}" enctype="multipart/form-data">
                    @csrf
                    <!--begin::Body-->
                    <div class="card-body">
                       
                        
                      
                        <div class="mb-3">
                        <label for="exampleInputPassword1" name="name" class="form-label">dep_name</label>
                        <input type="text" class="form-control"  name="name" id="emailField"  />
                        </div>
                        <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea 
                            name="description" 
                            class="form-control" 
                            rows="4"
                            placeholder="Enter description here..."
                        ></textarea>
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