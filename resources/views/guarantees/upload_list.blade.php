@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Uploaded Files</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Filename</th>
                <th>Type</th>
                <th>Uploaded By</th>
                <th>Uploaded At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($files as $file)
            <tr>
                <td>{{ $file->filename }}</td>
                <td>{{ $file->mime_type }}</td>
                <td>{{ $file->uploaded_by }}</td>
                <td>{{ $file->created_at }}</td>
                <td>
                    <form action="{{ route('guarantees.upload.delete', $file->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this file?')">
                         @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>

                <td>
                    <a href="{{ route('guarantees.upload.download', $file->id) }}" class="btn btn-sm btn-info">Download</a>

                        <form action="{{ route('guarantees.upload.delete', $file->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this file?')">
                          @csrf
                            @method('DELETE')
                         <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
