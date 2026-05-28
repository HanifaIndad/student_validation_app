<!DOCTYPE html> 
<html>
<head>
    <title>Student Information</title>
</head>
<body>
    <h1>Student Information</h1>
    <form action="{{ route('studentinfos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="birthday">Birthday:</label><br>
        <input type="date" id="birthday" name="birthday" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="image">Image:</label><br>
        <input type="file" id="image" name="image" accept="image/*"><br><br>

        <input type="submit" value="Submit">
    </form>

    @if(session('success'))
        <div style="color: green; margin-top: 20px;">{{ session('success') }}</div>
    @endif

    @foreach ($students as $student)
        <div>
            <h2>{{ $student->name }}</h2>
            <p>Birthday: {{ $student->birthday }}</p>
            <p>Email: {{ $student->email }}</p>
            @if ($student->image)
                <img src="{{ asset('images/' . $student->image) }}" alt="{{ $student->name }}" width="200">
            @endif
        </div>
    @endforeach

</body>
</html>