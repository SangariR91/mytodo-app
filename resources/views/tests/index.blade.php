<!DOCTYPE html>
<html>
<head>
    <title>Laravel Test App</title>
</head>
<body>

<h2>My Task List</h2>

<!-- Add Task Form -->
<form method="POST" action="/test">
    @csrf
    <input type="text" name="title" placeholder="Enter task title">
    <button type="submit">Add</button>
</form>

<hr>

<!-- Display Tasks -->
<ul>
@foreach($tests as $test)
    <li>
        {{ $test->title }}

        <form method="POST" action="/test/{{ $test->id }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
@endforeach
</ul>

</body>
</html>
