<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif
    <form action="{{ route('studentinfos.update', $studentInfo->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $studentInfo->name) }}" required>
        </div>
        <div>
            <label>Birthday</label>
            <input type="date" name="birthday" value="{{ old('birthday', $studentInfo->birthday) }}" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $studentInfo->email) }}" required>
        </div>
        <div>
            <label>Image</label>
            <input type="file" name="image">
            @if($studentInfo->image)
                <div><img src="{{ asset('images/' . $studentInfo->image) }}" alt="" style="max-width:150px"></div>
            @endif
        </div>
        <button type="submit">Update</button>
    </form>
</body>
</html>
