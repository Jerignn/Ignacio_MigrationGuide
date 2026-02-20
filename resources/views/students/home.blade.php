@extends('students.layout')

@section('navigation')
<nav>
    <div>
        <h1">Student Portal</h1>
        <div class="space-x-6">
            <a href="">Home</a>
            <a href="/students">Students</a>
            <a href="/create">Add Student</a>
        </div>
    </div>
</nav>
@endsection

@section('content')
<div>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <h1>Welcome To The Student Portal</h1>
    <p>A simple system to manage students!</p>

    <a href="/students">
       Go to Student List
    </a>
</div>
@endsection
