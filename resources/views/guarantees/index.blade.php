<!-- resources/views/guarantees/index.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Guarantees</h2>

    <a href="{{ route('guarantees.create') }}" class="btn btn-success mb-3">+ Add Guarantee</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Reference ID</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Applicant</th>
                <th>Beneficiary</th>
                <th>Expiry</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guarantees as $guarantee)
            <tr>
                <td>{{ $guarantee->reference_id }}</td>
                <td>{{ $guarantee->type }}</td>
                <td>{{ $guarantee->amount }} {{ $guarantee->currency }}</td>
                <td>{{ $guarantee->applicant_name }}</td>
                <td>{{ $guarantee->beneficiary_name }}</td>
                <td>{{ $guarantee->valid_until }}</td>
                <td>
                    <a href="{{ route('guarantees.edit', $guarantee) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('guarantees.destroy', $guarantee) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
