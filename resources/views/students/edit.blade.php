<div class="container mt-5">
    <h3>Edit Student</h3>

    <form action="/update/{{ $student->id }}" method="POST">
        @csrf

        <input type="text" name="student_id" value="{{ $student->student_id }}" class="form-control mb-2">
        <input type="text" name="name" value="{{ $student->name }}" class="form-control mb-2">
        <input type="text" name="grade" value="{{ $student->grade }}" class="form-control mb-2">
        <input type="number" name="marks" value="{{ $student->marks }}" class="form-control mb-2">

        <button class="btn btn-success">Update</button>
    </form>
</div>
