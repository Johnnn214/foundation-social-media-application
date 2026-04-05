@extends('layouts.master')

@section('title')
  Reply
@endsection
@section('content')

  <h1>Reply</h1>
  <div class= "form">
      <form method="post" action="{{url("/reply_action")}}">
      {{csrf_field()}}
          <input type="hidden" name="parentcommentID" value="{{$comment->CommentID}}">
          <input type="hidden" name="PostID" value="{{$comment->PostID}}">
          <br>
          @if (!session('username'))
          <label for="author"> Author </label>
          <input type="text" name="author" required>
          @endif
          <br>
          <label for="message">message</label>
          <input type="text" name="message" required>
          <br>
          <input type="submit" value= "reply" required>
      </form>            
  </div>

@endsection