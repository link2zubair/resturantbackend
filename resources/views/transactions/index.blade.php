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
            <a href="{{ route('transactions.create') }}" class="btn btn-outline-secondary d-sm-inline-block ">
              Add Transaction
            </a>
          </div>
        </div>
        <div class="card_body">
          <table class="table">
            <thead>
              <tr>
                <th scope="col">ID</th>
                <th scope="col">Title</th>
                <th scope="col">Amount</th>
                <th scope="col">Owner Name</th>
                <th scope="col">Store Name</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($transactions as $transaction)
              <tr>
                <th scope="row">{{ $transaction->id }}</th>
                <td>{{ $transaction->title }}</td>
                <td>{{ $transaction->amount }}</td>
                <td>{{ $transaction->owner_id }}</td>
                <td>{{ $transaction->store_id }}</td>
                
                <td>
                  <a href="{{ url('transactions/'.$transaction->id.'/edit') }}" class="btn btn-sm btn-green">Edit</a>
                  <form action="{{ route('transactions.delete' , $transaction->id) }}" method="post" style="display:inline" >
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