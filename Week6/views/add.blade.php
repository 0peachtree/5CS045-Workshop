@extends('layout')

@section('title', 'Add')

@section('content')

@if ($errors)
    <ul class="errors">
        @foreach ($errors as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<h2>Add Course</h2>

@include('partials.form')

@endsection