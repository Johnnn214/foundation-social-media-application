@extends('layouts.master')

@section('title')
  homepage
@endsection
@section('content')

    <h1>Home</h1>
    <div class= "form">
        <form method="post" action="{{url("home")}}">
        {{csrf_field()}}
        @if (!session('username'))
            <label for="author"> Author</label>
            <input type="text" name="author" required>
        @endif
            <br>
            <label for="title">Title </label>
            <input type="text" name="title" required>
            <br>
            <label for="message">Message</label>
            <input type="text" name="message" required>
            <br>
            <input type="submit" value= "Post">
        </form>            
    </div>
    <div>
        <ul>
        @foreach ($errors as $error) 
        <li>Error: {{$error}}</li>
        @endforeach
        </ul>
    </div>
    <h2>Post List</h2>
    <div>
        @if ($posts)
        <ul>
            @foreach($posts as $post)
                <li><a href="{{url("details/$post->PostID")}}">
                Author: {{$post->Author}} Title: {{$post->Title}} Date: {{$post->Date}} </a>Likes: {{$post->Likes}} Comments: {{ $post->CommentCount }} </li>
            @endforeach
        </ul>
        @else
            No Post found
        @endif  
    </div>
   
@endsection
