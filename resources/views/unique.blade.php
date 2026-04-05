@extends('layouts.master')

@section('title')
  Unique
@endsection
@section('content')

    <h1>Unique Users</h1>
    <div>
        @if ($users)
        <ul>
            @foreach($users as $user)
                <li><a href="{{url("uniquepost/$user->Username")}}"> Username: {{$user->Username}}</a></li>
            @endforeach
        </ul>
        @else
            <li> No users</li>
        @endif  
    </div>

@endsection