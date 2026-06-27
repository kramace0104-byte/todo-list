<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f9;
        }

        .container{
            width:900px;
            margin:50px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(238, 239, 197, 0.15);
        }

        h1{
            text-align:center;
            color:#333;
            margin-bottom:25px;
        }

        form{
            display:flex;
            gap:10px;
            margin-bottom:20px;
        }

        input[type=text]{
            flex:1;
            padding:12px;
            border:1px solid #5dcdec;
            border-radius:5px;
            font-size:16px;
        }

        .btn-add{
            background:#0d6efd;
            color:white;
            border:none;
            padding:12px 25px;
            border-radius:5px;
            cursor:pointer;
        }

        .btn-add:hover{
            background:#0b5ed7;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#343a40;
            color:white;
            padding:12px;
        }

        table td{
            padding:12px;
            border-bottom:1px solid #65de83;
            text-align:center;
        }

        .completed{
            color:green;
            font-weight:bold;
        }

        .pending{
            color:red;
            font-weight:bold;
        }

        .btn{
            border:none;
            padding:8px 15px;
            color:white;
            border-radius:5px;
            cursor:pointer;
            text-decoration:none;
            margin:2px;
        }

        .done{
            background:#198754;
        }

        .edit{
            background:#ffc107;
            color:black;
        }

        .delete{
            background:#dc3545;
        }

    </style>

</head>

<body>

<div class="container">

<h1>Todo List</h1>

<form action="/todos" method="POST">

    @csrf

    <input
        type="text"
        name="title"
        placeholder="Enter task">

    <button class="btn-add">Add Task</button>

</form>

<table>

<tr>
    <th>ID</th>
    <th>Task</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

@foreach($todos as $todo)

<tr>

<td>{{ $todo->id }}</td>

<td>{{ $todo->title }}</td>

<td>

@if($todo->completed)

<span class="completed">Completed</span>

@else

<span class="pending">Processing</span>

@endif

</td>

<td>

<form action="/todos/{{ $todo->id }}" method="POST" style="display:inline;">

    @csrf
    @method('PUT')

    <button class="btn done">

        {{ $todo->completed ? 'Undo' : 'Done' }}

    </button>

</form>

<a href="/todos/{{ $todo->id }}/edit" class="btn edit">
    Edit
</a>

<form action="/todos/{{ $todo->id }}" method="POST" style="display:inline;">

    @csrf
    @method('DELETE')

    <button class="btn delete">
        Delete
    </button>

</form>

</td>

</tr>

@endforeach

</table>

</div>

</body>
</html>