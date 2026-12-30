@extends('layout')

@section('title', 'Delete Course')

@section('content')

@if ($error)
    <p class="error">
        {{ $error }}
    </p>
@endif

<h2>Delete Course</h2>

<p>Are you sure you want to delete<strong>{{ $record['CourseName'] }}</strong>?</p>

<form method="post">
    <button type="submit">Yes, Delete</button>
    <a href="index.php">Cancel</a>
</form>

@endsection