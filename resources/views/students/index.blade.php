@if (session('success'))
  <div class="alert" style="color: green;">{{ session('success') }}</div>
@endif

<h1>Students</h1>
<a href="{{ route('students.create') }}">Register new student</a>
<br><br>

<table border="1" cellpadding="6">
  <tr><th>Name</th><th>Email</th><th>Phone</th><th>Major</th></tr>
  @forelse ($students as $student)
    <tr>
      <td>{{ $student->full_name }}</td>
      <td>{{ $student->email }}</td>
      <td>{{ $student->phone }}</td>
      <td>{{ $student->major }}</td>
    </tr>
  @empty
    <tr><td colspan="4">No students yet.</td></tr>
  @endforelse
</table>
