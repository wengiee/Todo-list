<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Todo - Todo App</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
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
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: #4CAF50;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        button {
            background-color: #2196F3;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #1976D2;
        }
        
        .cancel-link {
            display: inline-block;
            color: #666;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .cancel-link:hover {
            background-color: #f0f0f0;
            color: #333;
        }
        
        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info-box {
            background-color: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #1976D2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Todo</h1>
        <div class="subtitle">Update your task details</div>
        
        <!-- Display info about the todo being edited -->
        <div class="info-box">
            📌 You are editing: <strong>"{{ $todo->title }}"</strong>
        </div>
        
        <!-- Edit form -->
        <form action="{{ route('todos.update', $todo) }}" method="POST">
            @csrf
            @method('PUT') <!-- This tells Laravel it's a PUT request for updating -->
            
            <div class="form-group">
                <label for="title">Todo Title:</label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       placeholder="Enter your todo title..." 
                       value="{{ old('title', $todo->title) }}"
                       required>

                       <br> <br>
                <label for="description">Description:</label>
                <input type="text" id="description" name="description" placeholder="Enter your todo description..."
                    value="{{ old('title', $todo->description) }}">
                <br><br>

                <label for="deadline">Deadline</label>
                <input type="datetime-local" id="deadline" name="deadline" value="{{ old('title', $todo->deadline) }}"></div>
                
                @error('title')
                    <div class="alert alert-danger" style="margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="button-group">
                <button type="submit">Update Todo</button>
                <a href="{{ route('todos.index') }}" class="cancel-link">Cancel</a>
            </div>
        </form>
        
        <!-- Additional info -->
        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #999;">
            Created: {{ $todo->created_at->format('M d, Y h:i A') }}<br>
            Last updated: {{ $todo->updated_at->format('M d, Y h:i A') }}
        </div>
    </div>
</body>
</html>