@extends('layout.master')
@section('content')
<form method="POST" action="{{ route('users.update', $crud->id) }}">
    @csrf
    @method('PATCH')
    <div class="form-group">
        <label for="first_name"> First Name</label><br><br>
        <input type="text" class="form-control" id="first_name" name="first_name" value="{{ $crud->first_name }} " required><br><br>
    </div>
    <div class="form-group">
        <label for="last_name"> Last Name</label><br><br>
        <input type="text" class="form-control" id="last_name" name="last_name" value="{{ $crud->last_name }}" required><br><br>
    </div>
    <div class="form-group">
        <label for="gender"> Gender</label><br><br>
        <input type="text" class="form-control" id="gender" name="gender" value="{{ $crud->gender }}" required><br><br>
    </div>
    <div class="form-group">
        <label for="qualification"> Qualification</label><br><br>
        <input type="text" class="form-control" id="qualification" name="qualification" value="{{ $crud->qualification }}" ><br><br>
    </div>
    <button type="submit" class="btn btn-primary">Update User</button>
</form>
@endsection