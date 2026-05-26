@extends("master")
@section("content")
    <h1> Students </h1>

    <form action="{{  route('students.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Enter student name">   
        <br/>
        @error('name')<div>{{ $message }}</div>
        @enderror
        <br>
        <div><input type="submit" value="Add Student"></div>
    </form>
    <ul>
        @foreach($students as $student)
            <li>{{ $student->name }}</li>
        @endforeach
    </ul>
@endsection