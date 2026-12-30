<article class="card-body">
	@if (!empty($row['Image']))
		<img src="uploads/{{ $row['Image'] }}" alt="{{ $row['AltImage'] ?? '' }}">
	@endif
	<p>{{$row["CourseName"]}}</p>
	<p>{{ $row['Description'] ?? '' }}</p>
	@if ($username)
	<a href="edit.php?CourseID={{$row['CourseID']}}">Edit</a>

	<a href="delete.php?CourseID={{$row['CourseID']}}">Delete</a>
	@endif

	<a href="class.php" class="card-link">Enter Course</a>
</article>

