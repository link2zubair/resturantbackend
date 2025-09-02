@extends('layouts.tabler')

@section('title', 'Profile')

@section('content')
    <div class="container mt-3">
        <div class="row ">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                 <h2 class="page-title">
                     Edit Store  
                </h2>
            </div>
            <div class="col-12 col-md-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ url('stores') }}" class="btn btn-outline-secondary d-sm-inline-block">
                        Back to Stores
                    </a>
                </div>
            </div>
            <div class="card_body">
                <form method="POST" action="{{ route('stores.updatenow', $store->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label"> Name</label>
                        <input type="text" class="form-control" name="store_name" value="{{ $store->store_name }}" required>      
                        <div class="mb-3">                  
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" value="{{ $store->address }}" required>  
                            <div class="mb-3">
                                    <label for="owner">Owner:</label>
                                    <select name="owner" required>
                                        @foreach($owners as $owner)
                                        <option value="{{ $owner->id }}">{{ $owner->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-sm btn-blue">Update</button>       
                            </div>  
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection