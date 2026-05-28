<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Details</title>
</head>
<body>
    <h1>Student Details</h1>
    <div>
        <strong>Name:</strong> {{ $studentInfo->name }}
    </div>
    <div>
        <strong>Birthday:</strong> {{ $studentInfo->birthday }}
    </div>
    <div>
        <strong>Email:</strong> {{ $studentInfo->email }}
    </div>
    @if($studentInfo->image)
        <div><img src="{{ asset('images/' . $studentInfo->image) }}" alt="" style="max-width:200px"></div>
    @endif
</body>
</html>
