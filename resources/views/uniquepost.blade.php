@extends('layouts.master')

@section('title')
  Unique Post
@endsection
@section('content')

  <h1>{{$username}} Post</h1>
  <div>
      <ul>
      @foreach($posts as $post)
          <li><a href="{{url("details/$post->PostID")}}">
          Author: {{$post->Author}} Title: {{$post->Title}} Date: {{$post->Date}} </a> 
          Likes: {{$post->Likes}} Comments: {{ $post->CommentCount }}</li>
      @endforeach
      </ul>
  </div>

@endsection