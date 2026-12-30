<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>@yield('title', 'Home')</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
@include('partials.header') 
<main>
@yield('content')
</main>
@include('partials.footer')
</body>
</html>
