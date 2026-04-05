@extends('layouts.master')

@section('title')
  Details
@endsection
@section('content')
  <h1>{{$post->Title}}</h1>
  <div>
    <p>Author:{{$post -> Author}}</p>
    <p>Message: {{$post -> Message}}</p>
    <p>Date: {{$post -> Date}}</p>
    <p><a href="{{url("like/$post->PostID")}}"> Likes:</a>{{$post -> Likes}}</p>    
    <p><a href="{{url("delete/$post->PostID")}}">Delete item</a></p>
    <p><a href="{{url("update/$post->PostID")}}">Update</a><br></p>
  </div>
  <div>
    <h4>Comments</h4>
    @if ($comments)
    <ul>
        @foreach($comments as $comment)
            <li>
              <div>
                {{$comment->CommentID}}  Author: {{$comment->Username}} message: {{$comment->Message}} Date: {{$comment->Date}}
                <br> {{$comment->ParentCommentID}} 
                <a href="{{url("reply/$comment->CommentID")}}"">reply</a>
              </div>
            </li>
        @endforeach
    </ul>
    @else
        No comments 
    @endif  
  </div>
  <div class= "form">
      <form method="post">
      {{csrf_field()}}
      @if (!session('username'))
          <label for="author"> Author</label>
          <input type="text" name="author">
      @endif
          <br>
          <label for="message">Message</label>
          <input type="text" name="message" required>
          <br>
          <input type="submit" value= "comment" required>
      </form>            
  </div>

@endsection
