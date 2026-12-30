<article class="card-body">
	<img src="uploads/{{$row['Image']}}" alt="{{$row['AltImage'] or ''}}">
	<p>{{$row["CourseName"]}}</p>
	<p>{{ $row['Description'] ?? '' }}</p>

	<a href="class.php" class="card-link">Enter Course</a>
</article>