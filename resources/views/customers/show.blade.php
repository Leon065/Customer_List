@extends('layouts.app')
@section('title','Customer Detail')

@section('content')
  <h2 class="mb-3">Customer Detail</h2>
  <div class="card">
    <div class="card-body">
      <p><strong>CID:</strong> {{ $customer->id }}</p>
      <p><strong>Name:</strong> {{ $customer->name }}</p>
      <p><strong>Phone:</strong> {{ $customer->phone }}</p>
      <p><strong>Email:</strong> {{ $customer->email }}</p>
      <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>
      <a href="{{ route('customers.edit',$customer) }}" class="btn btn-primary">Edit</a>
    </div>
  </div>
@endsection
