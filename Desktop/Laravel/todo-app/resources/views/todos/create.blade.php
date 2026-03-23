<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Todo - Todo App</title>
    <!-- Add some basic CSS styling -->
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Create New Todo</h1>

        <!-- Display success message if exists -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Todo creation form -->
        <form action="{{ route('todos.store') }}" method="POST">
            @csrf <!-- CSRF protection token -->

            <div class="form-group">
                <label for="title">Todo Title:</label>
                <input type="text" id="title" name="title" placeholder="Enter your todo title..."
                    value="{{ old('title') }}" required>

                <br> <br>
                <label for="description">Description:</label>
                <input type="text" id="description" name="description" placeholder="Enter your todo description..."
                    value="{{ old('description') }}">
                <br><br>

                <label for="deadline">Deadline</label>
                <input type="datetime-local" id="deadline" name="deadline">

                <!-- Display validation errors -->
                @error('title')
                    <div style="color: red; margin-top: 5px;">{{ $message }}</div>
                @enderror

                <!-- Display validation errors -->
                @error('description')
                    <div style="color: red; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Create Todo</button>
            <a href="{{ route('todos.index') }}" class="back-link">← Back to Todo List</a>
        </form>
    </div>
</body>

</html>