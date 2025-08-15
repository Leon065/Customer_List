@extends('layouts.app')
@section('title','Customer List')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary fw-bold">Customer List</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mb-3 text-end">
        <a href="{{ route('customers.create') }}" class="btn btn-success btn-lg">
            <i class="bi bi-person-plus-fill"></i> Add New Customer
        </a>
    </div>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-dark text-white">
                <tr>
                    <th>CID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th class="text-center" style="width:220px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->phone }}</td>
                    <td>{{ $c->email }}</td>
                    <td class="text-center">
                        <a class="btn btn-outline-info btn-sm me-1" href="{{ route('customers.show',$c) }}">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a class="btn btn-outline-warning btn-sm me-1" href="{{ route('customers.edit',$c) }}">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('customers.destroy',$c) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this customer?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No customers yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $customers->links() }}
    </div>
</div>
@endsection
