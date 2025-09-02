@extends('layouts.tabler')

@section('title', 'Profile')
@section('content')
    <div class="container mt-3">
        <div class="row ">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                 <h2 class="page-title">
                     Store details
                </h2>
            </div>
            <div class="col-12 col-md-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('stores.create') }}" class="btn btn-outline-secondary d-sm-inline-block ">
                        Add Store
                    </a>
                </div>  
            </div>
            <div class="card_body">
                <table class="table">
                    <thead>
                      <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Address</th>
                        <th scope="col">Owner</th>
                        <th scope="col">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($stores as $store)
                      <tr>
                        <th scope="row">{{ $store->id }}</th>
                        <td>{{ $store->store_name }}</td>
                        <td>{{ $store->address }}</td>
                        <td>{{ $store->owner ?? 'No Owner' }}</td>
                        <td>
                            <a href="{{ url('stores/'.$store->id.'/edit') }}" class="btn btn-sm btn-green">Edit</a>
                            <form action="{{ route('stores.delete' , $store->id) }}" method="post" style="display:inline" >
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
            </div>
        </div>
    </div>
</div>
</div>
@endsection



                     

                        
                      
