@extends('layouts.front')

@section('title', 'Posts Page')

@section('content')
    <h1 class="text-center">All Posts</h1>
    <table id="example" class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Post Title</th>
                <th>Author</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>My First Post</td>
                <td>Admin</td>
            </tr>
        </tbody>
    </table>

    <script>
        new DataTable('#example');
    </script>
@endsection
