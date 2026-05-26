@extends('master')
@section('content')
    <h1> Form </h1>
    <form action="{{ route('forms.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Form</label><br>
        <input type="file" name="image"><br><br>
        <input type="submit" value="Upload">
    </form>
    @foreach ($forms as $form)

    <div>
        <img src="{{ Storage::url($form->path) }}" alt="Form Image" width="200">
    </div>
    @endforeach
@endsection