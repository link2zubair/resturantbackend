@extends('layouts.tabler')

@section('title', 'Profile')
@section('content')
<div class="container mt-3">
    <div class="row ">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="page-title">
                        Transactions details
                    </h2>
                </div>
                <div class="col-12 col-md-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="{{ route('transactions') }}" class="btn btn-outline-secondary d-sm-inline-block ">
                            Back
                        </a>
                    </div>
                </div>
                <div class="card_body">
                    <form action="{{ route('transactions.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="number" class="form-control" id="amount" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="owner_id" class="form-label">Select Owner</label>
                            <select name="owner_id" class="form-control" required>
                                <option value="">-- Select Owner --</option>
                                @foreach($owners as $owner)
                                <option value="{{ $owner->name }}">{{ $owner->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="store_id" class="form-label">Select Store</label>
                            <select name="store_id" class="form-control" required>
                                <option value="">-- Select Store --</option>
                                @foreach($stores as $store)
                                <option value="{{ $store->name }}">{{ $store->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        
                        
                        <button type="submit" class="btn btn-primaryblue">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
