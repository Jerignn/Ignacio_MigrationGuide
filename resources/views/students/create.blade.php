<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <h1>Add students</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        @method('post')

        <label for="name">Name</label>
        <input type="text" name="name" id="name">

        <label for="email">Email</label>
        <input type="email" name="email" id="email">

        <label for="course">Course</label>
        <input type="text" name="course" id="course">

         <label for="year">Year</label>
        <input type="year" name="year" id="year">

        <button type="submit">Submit</button>
            <a href="/home">Go Back</a>

    </form>


</body>
</html>
