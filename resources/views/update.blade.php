@extends('layouts.master')

@section('title')
  Update
@endsection
@section('content')

    <h1>Update post</h1>
    <div class= "form">
        <form method="post" action="{{url("/update_action")}}">
        {{csrf_field()}}
            <input type="hidden" name="PostID" value="{{ $post->PostID }}" >
            <label for="title">Title </label>
            <input type="text" name="title" value="{{$post->Title }}" required>
            <br>
            <label for="message">message</label>
            <input type="text" name="message" value="{{$post->Message }}" required>
            <br>
            <input type="submit" value= "Update">
        </form>            
    </div>
    <div>
        <ul>
            @foreach ($errors as $error) 
            <li>Error: {{$error}}</li>
            @endforeach
        </ul>
    </div>

@endsection