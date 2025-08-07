@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Upload Guarantees (CSV, JSON, XML)</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guarantees.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="file">Select File (CSV, JSON, or XML)</label>
            <input type="file" name="file" class="form-control" accept=".csv,.json,.xml" required>
        </div>
        <button class="btn btn-primary">Upload</button>
    </form>
</div>
@endsection
