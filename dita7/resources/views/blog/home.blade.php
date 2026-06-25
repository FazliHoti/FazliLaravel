@extends('blog.master')
@section('title', 'Home Page')
@section('content')
    <h1>Welcome to My Blog</h1>
    <p>This is the home page of my blog. Here you will find the latest posts and updates.</p>
    <div>
        <h2>Latest Posts</h2>
        <ul>
            <li><a href="#">Post 1: Introduction to Laravel</a></li>
            <li><a href="#">Post 2: Understanding Blade Templates</a></li>
            <li><a href="#">Post 3: Building a Blog with Laravel</a></li>
        </ul>
    </div>
    <div>
        <h2>About Me</h2>
        <p>Hi, I'm John Doe, a web developer and blogger. I love sharing my knowledge about Laravel and web development.</p>
    </div>
@endsection