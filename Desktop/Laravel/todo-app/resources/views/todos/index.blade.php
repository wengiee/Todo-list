<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Todos - Todo App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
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
        
        .create-btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .create-btn:hover {
            background-color: #45a049;
        }
        
        .todos-list {
            list-style: none;
            padding: 0;
        }
        
        .todo-item {
            background: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }
        
        .todo-item:hover {
            background: #f0f0f0;
            transform: translateX(5px);
        }
        
        .todo-title {
            font-size: 16px;
            color: #333;
            margin: 0;
        }
        
        .todo-meta {
            font-size: 12px;
            color: #999;
            margin-top: 8px;
        }

        .todo-deadline{
                font-size: 12px;
            color: #999;
            margin-top: 8px;
        
        }
        
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #999;
        }
        
        .empty-state p {
            margin: 10px 0;
        }
        
        .btn-create {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .btn-create:hover {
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
        .edit-btn {
            background-color: #2196F3;
            color: white;
            padding: 5px 15px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        
        .edit-btn:hover {
            background-color: #1976D2;
        }
        .delete-form {
            display: inline-block;
        }
        
        .delete-btn {
            background-color: #f44336;
            color: white;
            padding: 5px 15px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        
        .delete-btn:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 My Todo List</h1>
        <div class="subtitle">Manage your tasks efficiently</div>
        
        <!-- Display success message if exists -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- Button to create new todo -->
        <a href="{{ route('todos.create') }}" class="create-btn">+ Create New Todo</a>
        
        <!-- Check if there are todos -->
        @if($todos->count() > 0)
            <ul class="todos-list">
                @foreach($todos as $todo)
                    <li class="todo-item">
                        <div class="todo-title">
                            {{ $loop->iteration }}. {{ $todo->title }}
                        </div>
                        <div class="todo-description">
                            Description: {{ $todo->description }}
                        </div>
                        <div class="todo-deadline">
                            Deadline: {{ $todo->deadline->format('M d, Y h:i A') }}
                        </div>
                        <div class="todo-meta">
                            Created: {{ $todo->created_at->format('M d, Y h:i A') }}
                        </div>
                        <div class="todo-actions">
                            <a href="{{ route('todos.edit', $todo) }}" class="edit-btn">Edit</a>
                            <form action="{{ route('todos.destroy', $todo) }}" 
                                  method="POST" 
                                  class="delete-form"
                                  onsubmit="return confirm('Are you sure you want to delete "{{ $todo->title }}"? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
            
            <!-- Show total count -->
            <div style="margin-top: 20px; padding: 10px; background: #f0f0f0; border-radius: 5px; text-align: center;">
                Total Todos: {{ $todos->count() }}
            </div>
        @else
            <!-- Empty state when no todos exist -->
            <div class="empty-state">
                <p>🎉 No todos yet! Time to be productive.</p>
                <p>Create your first todo to get started.</p>
                <a href="{{ route('todos.create') }}" class="btn-create">Create Your First Todo</a>
            </div>
        @endif
    </div>
</body>
</html>