<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

    <h1>Student Details</h1>

    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Course:</strong> {{ $student->course }}</p>

    <br>

    <!-- Back button -->
    <a href="{{ route('students.index') }}">Back to List</a>

    <br><br>

    <!-- Edit button -->
    <a href="{{ route('students.edit', $student->id) }}">Edit</a>

    <br><br>

    <!-- Delete button -->
    <form action="{{ route('students.destroy', $student->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>

</body>
</html>