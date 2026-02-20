<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>EDIT</h1>

    <form action="{{ route('student.update', $student) }}" method="post">
        @csrf
        @method('PUT')

        <label for="name"> Name </label>
        <input type="text" name="name" id="name" value="{{ $student->name }}">

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="{{ $student->email }}">

        <label for="course">Course</label>
        <input type="text" name="course" id="course" value="{{ $student->course }}">

        <label for="year">Year</label>
        <input type="year" name="year" id="year" value="{{ $student->year }}">

        <button type="submit">Update!</button>
            <a href="/home">Go Back</a>


    </form>
</body>
</html>