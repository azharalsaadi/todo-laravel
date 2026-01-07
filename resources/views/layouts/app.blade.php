<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Todo App')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .container { max-width: 700px; margin: auto; }
        .alert { background: #d4edda; padding: 10px; margin-bottom: 10px; }
        .todo { display: flex; justify-content: space-between; padding: 10px; border: 1px solid #ccc; margin-bottom: 5px; }
        .completed { text-decoration: line-through; color: gray; }
    </style>
</head>
<body>

<div class="container">
    <h2>Todo App</h2>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>
