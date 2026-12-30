<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Class</title>
    <link rel="stylesheet" href="classStyle.css">
</head>
<body>
@include('partials.header') 
<main>
    <section class="video-section">
        <video controls src=""></video>

        <div class="description">
            <p><span>Class 1</span></p>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                Maecenas euismod pharetra rutrum. In non laoreet diam.
                Donec interdum justo id ligula congue tincidunt.
            </p>
        </div>
    </section>

    <div class="sidenav">
        <ul class="class">
            <li><a href="#class1">Class 1</a></li>
            <li><a href="#class2">Class 2</a></li>
            <li><a href="#class3">Class 3</a></li>
            <li><a href="#class4">Class 4</a></li>
            <li><a href="#class5">Class 5</a></li>
        </ul>
    </div>
</main>
@include('partials.footer')
</body>
</html>