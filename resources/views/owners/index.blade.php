@extends('layouts.tabler')

@section('title', 'Profile')

@section('content')


    <div class="container mt-3">
        <div class="row ">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                 <h2 class="page-title">
                     Owner details 
                </h2>
                
            </div>
            <div class="col-12 col-md-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('owners.create') }}" class="btn btn-outline-secondary d-sm-inline-block ">
                        Add Owner
                    </a>
                </div>
            </div>
            <div class="card_body">

                <table class="table">
                    <thead>
                      <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Role</th>
                        <th scope="col">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($owners as $owner)
                      <tr>
                        <th scope="row">{{ $owner->id }}</th>
                        <td>{{ $owner->name }}</td>
                        <td>{{ $owner->email }}</td>
                        <td>{{ $owner->phone }}</td>
                        <td>{{ $owner->role }}</td>
                        <td>
                            <a href="{{ url('owners/'.$owner->id.'/edit') }}" class="btn btn-sm btn-green">Edit</a>
                            <form action="{{ route('owners.delete' , $owner->id) }}" method="post" style="display:inline" >
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                    
    

            <                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         div>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          

       </div> 
       </div>   
                
                



@endsection