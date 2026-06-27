<!DOCTYPE html>
<html>
<head>
    <title>Edit Todo</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            width: 500px;
            margin: 50px auto;
        }

        h1{
            text-align: center;
        }

        input{
            width: 100%;
            padding: 10px;
            margin: 15px 0;
            font-size: 16px;
        }

        button{
            padding: 10px 20px;
            background: #3a31ea;
            color: white;
            border: none;
            cursor: pointer;
        }

        a{
            margin-left: 10px;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <h1>Edit Todo</h1>

    <form action="{{ route('todos.update', $todo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input
            type="text"
            name="title"
            value="{{ old('title', $todo->title) }}"
            required>

        <button type="submit">Update</button>

        <a href="/">Cancel</a>
    </form>

</body>
</html>