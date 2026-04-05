<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function create(Request $request)
{
    if (!$request->session()->has('username')) {
        $request->session()->put('username', $author);
    }

    return redirect('/home');
}
}
