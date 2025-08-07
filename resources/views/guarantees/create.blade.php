<!-- resources/views/guarantees/create.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create New Guarantee</h2>

    <form action="{{ route('guarantees.store') }}" method="POST">
        @csrf
        @include('guarantees.form')
        <button type="submit" class="btn btn-primary">Save Guarantee</button>
    </form>
</div>
@endsection
