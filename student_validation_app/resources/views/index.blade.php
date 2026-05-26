<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
</head>
<body>

    <h2>Student Registration</h2>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('student.store') }}" method="POST">

        @csrf

        <input type="text" name="name" placeholder="Name">
        <br><br>

        <input type="email" name="email" placeholder="Email">
        <br><br>

        <input type="number" name="age" placeholder="Age">
        <br><br>

        <button type="submit">Save</button>

    </form>

    <hr>

    <h2>Student Records</h2>

    @foreach ($students as $student)
        <p>
            {{ $student->name }} |
            {{ $student->email }} |
            {{ $student->age }}
        </p>
    @endforeach

</body>
</html>
