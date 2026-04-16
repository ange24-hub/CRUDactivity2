<h1>Confirm Delete</h1>

<p>Are you sure you want to delete {{ $student->name }}?</p>

<form action="{{ route('students.destroy', $student->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Yes, Delete</button>
</form>

<a href="{{ route('students.index') }}">Cancel</a>