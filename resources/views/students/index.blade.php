<!DOCTYPE html>
<html>
<head>
    <title>Student Record System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Student Record System</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- ADD FORM -->
    <form action="/add" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col"><input type="text" name="student_id" placeholder="Student ID" class="form-control"></div>
            <div class="col"><input type="text" name="name" placeholder="Name" class="form-control"></div>
            <div class="col"><input type="text" name="grade" placeholder="Grade" class="form-control"></div>
            <div class="col"><input type="number" name="marks" placeholder="Marks" class="form-control"></div>
            <div class="col"><button class="btn btn-primary">Add</button></div>
        </div>
    </form>

    <!-- TABLE -->
    <table class="table table-dark">
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Name</th>
            <th>Grade</th>
            <th>Marks</th>
            <th>View</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>

        @foreach($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->student_id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->grade }}</td>
            <td>{{ $student->marks }}</td>

            <td><a href="/view/{{ $student->id }}" class="btn btn-info">👁</a></td>
            <td><a href="/edit/{{ $student->id }}" class="btn btn-primary">Edit</a></td>
            <td>
                <a href="/delete/{{ $student->id }}" class="btn btn-danger"
                   onclick="return confirm('Delete this student?')">
                   Delete
                </a>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>
