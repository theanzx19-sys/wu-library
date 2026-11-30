@if (session('success'))
  <div class="alert">{{ session('success') }}</div>
@endif

<h1>Register Student</h1>

<form action="{{ route('students.store') }}" method="POST">
  @csrf

  <input type="text" name="full_name" placeholder="Full name" value="{{ old('full_name') }}">
  @error('full_name') <small>{{ $message }}</small> @enderror
  <br><br>

  <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
  @error('email') <small>{{ $message }}</small> @enderror
  <br><br>

  <input type="text" name="phone" placeholder="Phone (optional)" value="{{ old('phone') }}">
  <br><br>

  <input type="text" name="major" placeholder="Major" value="{{ old('major') }}">
  @error('major') <small>{{ $message }}</small> @enderror
  <br><br>

  <button type="submit">Register</button>
</form>
