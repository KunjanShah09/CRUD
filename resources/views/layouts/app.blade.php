<!DOCTYPE html>
<html>
<head>
    <title>Laravel Student CRUD</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <a class="navbar-brand" href="{{ route('students.index') }}">Student CRUD</a>
</nav>

@yield('content')
</body>
</html>
