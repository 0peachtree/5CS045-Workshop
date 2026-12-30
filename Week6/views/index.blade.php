
@extends('layout')

@section('title', 'Home')

@section('content')

<section class="announcements">
    <h1>Announcements</h1>

    <article class="card-body">
        <p><span>Announcement 1</span></p>
        <audio controls src=""></audio>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        <a href="#" class="card-link">Read More</a>
    </article>

    <article class="card-body">
        <p><span>Announcement 2</span></p>

        <figure>
            <img src="images/img1.jpg" alt="Announcement 2">
            <figcaption>Announcement 2</figcaption>
        </figure>

        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        <aside>Lorem ipsum dolor sit amet.</aside>

        <a href="#" class="card-link">Read More</a>
    </article>
</section>

<section class="subject-section" id="subject">
    <div class="section-header">
	    <h1>Subjects</h1>
        @if ($username)
	       <a href="add.php" class="btn">Add Course</a>
        @endif
	</div>
    @if (empty($Courses))
        <p>No records found.</p>
    @else
        <div class="subject">
            @foreach ($Courses as $row)
                @include('partials.subjects', ['row' => $row])
            @endforeach
        </div>
    @endif
</section>

<section>
    <h1>Featured Course</h1>
    <h2>Beginner Courses</h2>

    <div class="subject">
        @foreach ($byLevel as $row)
            @include('partials.subjects', ['row' => $row])
        @endforeach
    </div>
</section>

<section>
    <h2>Course List</h2>

    <ul class="course-list">
        @foreach ($summ as $class)
            <li>{{ $class }}</li>
        @endforeach
    </ul>

    <p>Total study time: {{ $totalWeeks }} weeks</p>
</section>

@endsection
