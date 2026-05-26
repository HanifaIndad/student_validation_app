@extends('layout.master')
@section('content')
<table border="1px">
    <thead>
        <tr>
        <td> ID </td>
        <td> First Name </td>
        <td> Last Name </td>
        <td> Gender </td>
        <td> Qualifications </td>
        <td> Delete </td>
        <td> Edit </td>
    </tr>
    </thead>
    <tbody>
        @foreach($cruds as $crud)
        <tr boarder="none">
            <td>{{$crud->id}}</td>
            <td>{{$crud->first_name}}</td>
            <td>{{$crud->last_name}}</td>
            <td>{{$crud->gender}}</td>
            <td>{{$crud->qualification}}</td>
            <td>
                <form action="{{route('user.destroy', $crud->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btndanger" type="submit">Delete</button>
                </form>
            </td>
            <td>
                <form action="{{route('users.edit', $crud->id)}}" method="GET">
                    @csrf
                    <button class="btn btndanger" type="submit">Edit</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
    </table>
@endsection
   