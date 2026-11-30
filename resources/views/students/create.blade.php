<h2>Register Student</h2>

<form action="" method="POST">

    @csrf

    <label>Name:</label>
    <input type="text" name="name" value="{{ old('name') }}">

    <br><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}">

    <br><br>

    <label>Age:</label>
    <input type="number" name="age" value="{{ old('age') }}">

    <br><br>

    <label>Major:</label>
    <input type="text" name="major" value="{{ old('major') }}">

    <br><br>

    <button type="submit">Save Student</button>

</form>

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p style="color: red">{{ $error }}</p>
    @endforeach
@endif