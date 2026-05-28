<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create Student</title>
</head>
<body>
    <h1>Create Student</h1>
    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif
    <form action="{{ route('studentinfos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Birthday</label>
            <input type="date" name="birthday" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Image</label>
            <input type="file" name="image" required>
        </div>
        <button type="submit">Save</button>
    </form>
</body>
</html>
