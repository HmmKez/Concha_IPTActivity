<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<meta name="Description" content="Enter your description here"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<title>Laravel</title>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand">Courses</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('home') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('students') }}">Students</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('teachers') }}">Teachers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('courses') }}">Courses</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<h1>Courses</h1>
@foreach($courses as $course)
        <div style="margin-bottom: 30px; border: 1px solid #ccc; padding: 10px;">
            <h2>{{ $course->name }}</h2>
            <p>{{ $course->description }}</p>

            <h3>Students</h3>
            @if($course->students->count() > 0)
                <ul>
                    @foreach($course->students as $student)
                        <li>{{ $student->name }}</li>
                    @endforeach
                </ul>
            @else
                <p>No students enrolled.</p>
            @endif

            <h3>Teachers</h3>
            @if($course->teachers->count() > 0)
                <ul>
                    @foreach($course->teachers as $teacher)
                        <li>{{ $teacher->name }} - Contact: {{ $teacher->contact_info }}</li>
                    @endforeach
                </ul>
            @else
                <p>No teachers assigned.</p>
            @endif
        </div>
    @endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>
</html>