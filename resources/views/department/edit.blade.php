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
                  <div class="card-header"><div class="card-title">update Department</div></div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="POST" action="{{ route('department.update',$fetchdata->id) }}" enctype="multipart/form-data">
                    @csrf
                     @method('PUT')
                    <!--begin::Body-->
                    <div class="card-body">
                       
                        
                      
                        <div class="mb-3">
                        <label for="exampleInputPassword1" name="name" class="form-label">dep_name</label>
                        <input type="text" class="form-control" value="{{ $fetchdata->name }}"  name="name" id="emailField"  />
                        </div>
                        <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea  
                            name="description" 
                            class="form-control" 
                            rows="4"
                            placeholder="Enter description here..."
                        >{{ $fetchdata->description }}</textarea>
                        </div>
                      
                       
                        <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $fetchdata->status == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $fetchdata->status == '0' ? 'selected' : '' }}>Inactive</option>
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