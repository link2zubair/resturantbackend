@extends('layouts.tabler')

@section('title', 'Profile')

@section('content')


    <div class="container mt-3">
        <div class="row ">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                 <h2 class="page-title">
                     Edit Owners
                </h2>
                
            </div>
            <div class="col-12 col-md-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ url('owners') }}" class="btn btn-outline-secondary d-sm-inline-block">
                        Back to Owners
                    </a>
                </div>  
            </div>
            <div class="card_body">
                <form action="{{ route('owners.edit', $owners->id) }}" method="POST" >
                    @csrf   
                   @method('PUT')
                    <input type="hidden" name="id" value="{{$owners->id}}">
                    <div class="mb-3">
                        <label class="form-label"> Name</label>
                        <input type="text" class="form-control" name="name" value="{{$owners->name}}"  required>
                        <div class="mb-3">
                    <label class="form-label">Email</label>
                        <input type="text" class="form-control" name="email" value="{{$owners->email}}"  required>
                        <div class="mb-3">
                    <label class="form-label">Password</label>
                        <input type="text" class="form-control" name="password" value="{{$owners->password}}"  required>    
                        <div class="mb-3">
                    <label class="form-label">Role</label>
                        <input type="text" class="form-control" name="Role" value="{{$owners->Role}}"  required>    
                        <div class="mb-3">
                    <label class="form-label">Email Varification</label>
                        <input type="text" class="form-control" name="email_varification" value="{{$owners->email_varification}}"  required> 
                        <div class="mb-3">
                    <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" value="{{$owners->phone}}" required> 
                    </div>     
                    <div class="mb-3">
                        <button type="submit" class="btn  border-t-indigo-500">Update</button>   
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>
                    </form> 
                
             </div>

    

            </div>    
        </div>
    </div>        



@endsection