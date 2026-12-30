@extends('layout')

@section('title', 'Edit')

@section('content')

@if ($errors)
    <ul class="errors">
        @foreach ($errors as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<h2>Edit Course</h2>

@include('partials.form')

@endsection