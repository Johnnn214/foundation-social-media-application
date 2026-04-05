<!DOCTYPE html>
<html lang="en">
    <head>
        <title>@yield('title')</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="{{asset('/css/app.css')}}"type="text/css">    
    </head>

    <body>
        <nav>
            <a href="{{url("/home")}}">Home Page</a>
            <a href="{{url("/unique")}}">Unique Users</a>
        </nav>
        <div class="container">
        @yield('content')
        </div>
        <footer>John Mar Quirona</footer>
    </body>
</html>