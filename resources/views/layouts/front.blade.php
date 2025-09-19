<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
</head>

<body>
    <div class="container">
        <div class="nav">
            <ul>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/posts') }}">Posts</a>
                <a href="{{ url('/posts/create') }}">Create Post</a>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/posts') }}">Posts</a>
                <a href="{{ url('/posts/create') }}">Create Post</a>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/posts') }}">Posts</a>
                <a href="{{ url('/posts/create') }}">Create Post</a>
                 
            </ul>

        </div>
        
        <div class="content">
            @yield('content')
        </div>

        <div class="footer">
            <p class="text-center">Copyright &copy; {{ date('Y') }}</p>
        </div>
    </div>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>