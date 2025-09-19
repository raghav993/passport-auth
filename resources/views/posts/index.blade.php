@extends('layouts.front')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h4 class="my-3">All Posts</h4>
            @foreach($posts as $post)
            {{$post->title}}
            @endforeach
        </div>
    </div>
</div>

@endsection