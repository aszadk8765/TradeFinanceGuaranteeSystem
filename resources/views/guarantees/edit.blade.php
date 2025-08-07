<!-- resources/views/guarantees/edit.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Guarantee: {{ $guarantee->reference_id }}</h2>

    <form action="{{ route('guarantees.update', $guarantee) }}" method="POST">
        @csrf @method('PUT')
        @include('guarantees.form')
        <button type="submit" class="btn btn-success">Update Guarantee</button>
    </form>
</div>
@endsection
