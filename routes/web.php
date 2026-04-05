<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Route for home page
Route::get('/home', function () {
    // Get list of posts 
    $posts = get_Posts();
    //dd($posts);
    return view('home')->with('posts', $posts);
});

// Route for creating new post
Route::post('/home', function () {
    $author = request('author');
    // If the author is not in session, then it will be stored in session
    if (!session('username')){
    session(['username' => $author]);
    }
    //retrieving author from session
    $author = session('username');
    $title = request('title');
    $message = request('message');
    // add post
    $errors = add_Post($author, $title, $message);
    // if not errors is empty will return with errors
    if (!empty($errors)) {
        $posts = get_Posts();
        return view('home')->with('posts', $posts)->with('errors', $errors);
    }
    // if no errors redirects to home
    return redirect('/home');
});

// Route for details page
Route::get('/details/{PostID}', function($PostID) {
    //get the post and comments
    $post = get_Post($PostID);
    //dd($post);
    $comments = get_Comments($PostID);
    //dd($comments);
    return view('details')->with('post', $post)->with('comments', $comments);
});

// route for adding comments
Route::post('/details/{PostID}', function ($PostID) {
    $author = request('author');
    // If the author is not in session, then it will be stored in session
    if (!session('username')){
        session(['username' => $author]);
        }
    //retrieving author from session
    $author = session('username');
    //getting the UserID of the author/username
    $user = get_add_UserID($author);
    $message = request('message');
    // adding comment
    add_comment($user->UserID, $message, $PostID);
    //get the post and comments
    $post = get_Post($PostID);
    $comments = get_Comments($PostID);
    return view('details')->with('post', $post)->with('comments', $comments);
    //dd($comments);
     //dd($userID->UserID);
});
// route for updating post
Route::get('update/{PostID}', function($PostID){
    //gets the postId of the post
    $post = get_Post($PostID);
    return view('update')->with('post', $post);
});
// route/action when is update clicked 
Route::post('/update_action', function(){
    $PostID = request('PostID');
    $title = request('title');
    $message = request('message');
    // updating title and message post
    $errors = update_Post($PostID, $title, $message);
    // if not errors is empty will return with errors
    if (!empty($errors)) {
        return redirect(url("update/$PostID"))->with('errors', $errors);
    }
    // if no errors will be redirected to details page with the updated post
    return redirect(url("details/$PostID"));
});
// route for deleting post
Route::get('delete/{PostID}', function($PostID){
    // deteting post
    delete_Post($PostID);
    return redirect(url("/home"));
});
// route for unique users
Route::get('/unique', function () {
    // getting all unique users
    $users =get_UniqueUsers();
    return view('unique')->with('users', $users);
});
// route for the user's post
Route::get('/uniquepost/{Username}', function ($Username) {
    // getting user's post
    $posts = get_UserPost($Username);
    //dd($posts);
    return view('uniquepost')->with('posts', $posts)->with('username', $Username);
});

// route for reply page
Route::get('reply/{CommentID}', function($CommentID){
    $comment = get_Comment($CommentID);
    return view('reply')->with('comment', $comment);
});

// route/action when is reply is clicked
Route::post('/reply_action', function(){
    $parentcommentID = request('parentcommentID');
    $message = request('message');
    $PostID = request('PostID');
    $author = request('author');
    // If the author is not in session, then it will be stored in session
    if (!session('username')){
        session(['username' => $author]);
        }
    //retrieving author from session
    $author = session('username');
    //getting the UserID of the author/username
    $user = get_add_UserID($author);
    $message = request('message');
    // adding comment
    $reply = add_reply($user->UserID, $message, $PostID, $parentcommentID);
    return redirect(url("/details/$PostID"));
});

// route/action when is reply is clicked
Route::get('like/{PostID}', function($PostID){
    $post = get_Post($PostID);
    $like = $post->Likes + 1;
    like_Post($like, $PostID);
    //dd($like);
    return redirect(url("details/$PostID"));
});

function like_Post($Like,$PostID){
    $sql = "update Post set Likes = ? where PostID = ?";
    DB::update($sql , array($Like, $PostID));
}

// funtion for getting replies of comment
function get_replies($CommentID,$ParentCommentID){
    // getting the reply
    $sql = "select * from Comment where 
    CommentID=? and ParentCommentID=?";
    $replies = DB::select($sql, array($CommentID,$ParentCommentID));
    return $replies;
}

// funtion for replying to comment
function add_reply($UserID, $Message, $PostID, $ParentCommentID){
    // adding the reply
    $sql = "insert into Comment (UserID, Message, PostID, ParentCommentID) values (?, ?, ?, ?)";
    DB::insert($sql, array($UserID, $Message, $PostID, $ParentCommentID));
}

// funtion for getting comment
function get_comment($CommentID){
    // selecting the comment based on the CommentID
    $sql = "select * from Comment where 
    CommentID=?";
    $comments = DB::select($sql, array($CommentID));
    // returns comment
    $comment = $comments[0];
    return $comment;

}

// function for getting or adding the user and getting their UserID
function get_add_UserID($username){
    // getting the userID from user table
    $sql = "select UserID
    from User where Username = ?";
    $users = DB::select($sql, array($username));
    // checking if the users array count is not one
    if (count($users)!= 1){
        // if not one, insert new user to database
        $sql = "insert into User (Username) values (?)";
        DB::insert($sql,  array($username));
        // get the new user
        $sql = "select UserID
        from User where Username = ?";
        $users = DB::select($sql, array($username));
        //return user 
        $user = $users[0];
        return $user;
    }else{
    // if one, return user
        $user = $users[0];
        return $user;
    }
}
// Function getting list of unique users who made posts
function get_UniqueUsers(){
    // selecting users who made posts
    $sql = "select distinct User.Username
            from User
            join Post on User.Username = Post.Author";
    $users = DB::select($sql);
    // returning those users
    return $users;
}

// Function for getting list of posts with comment counts
function get_Posts(){
    // selecting post and user count
    $sql = "select *, 
        (select count(*) 
        from Comment 
        where Comment.PostID = Post.PostID) as CommentCount
        from Post
        ORDER BY Post.Date DESC";
    $posts = DB::select($sql);
    // returning the posts
    return $posts;
}
// Function for geting list of posts made by a specific user
function get_UserPost($Username){
    // selecting post made by specific users
    $sql = "select *, 
        (select count(*) 
        from Comment 
        where Comment.PostID = Post.PostID) as CommentCount
        from Post where Author=?"; 
    $posts = DB::select($sql, array($Username));
    // returning posts
    return $posts;
}
// Function for getting specific post by PostID
function get_Post($PostID){
    // selecting the post based on the PostID
    $sql = "select * from POST where POSTID=?";
    $posts = DB::select($sql, array($PostID));
    // check if posts array count is not one
    if (count($posts)!= 1){
    // if one returns messafes
        die("Something has gone wrong, invalid query or result: $sql");
    }
    // if not one returns post
    $post = $posts[0];
    return $post;
}
// Function for getting comments for a specific post by PostID
function get_Comments($PostID){
    // selecting the comments based on the PostID
    // $sql = "select * from Comment,User where 
    // User.UserID=Comment.UserID and Comment.ParentCommentID is NULL and Comment.POSTID=?";
    $sql = "select * from Comment,User where 
    User.UserID=Comment.UserID and Comment.POSTID=?";
    $comments = DB::select($sql, array($PostID));
    // returns comment
    return $comments;
}
// Function for adding a new post and handle validation
function add_Post($Author, $Title, $Message){
    // error array
    $errors = [];
    // checks if the title is at least 3 characters long 
    //if title is shorter than 3 char it will append "Title needs to be at least 3 characters long." to the errors array
    if (strlen($Title) < 3) {
        $errors[] = "Post title must have at least 3 characters.";
    }
    // checks if the author has any numeric value
    //if author has any numeric value append "Author name must not contain numeric characters." to the errors array 
    if (preg_match('/[0-9]/', $Author)) {
        $errors[] = "Author name must not contain numeric characters";
    }
    // checks if the message is at least 5 words
    //if message is shorter than 5 words it will append "Message must have at least 5 words." to the errors array 
    if (str_word_count($Message) < 5) {
        $errors[] = "Message must have at least 5 words.";
    }
    // checks id error array is empty and will procced to add the post
    if (empty($errors)) {
        // selecting username from user table by username
        $sql = "select Username from User where Username=?";
        $user = DB::select($sql, array($Author));
        // if the user is not in the database it will insert a new user
        if (!$user) {
            $sql = "insert into User (Username) values (?)";
            DB::insert($sql,  array($Author));
        }
        // adding post
        $sql1 = "insert into POST (Author, Title, Message) values (?, ?, ?)";
        DB::insert($sql1,  array($Author, $Title, $Message));
    }
    // if error array is not empty it will return the error array
    return $errors;
}
// Function for adding a new comment
function add_Comment($UserID, $Message, $PostID){
    // adding the comment
    $sql = "insert into Comment (UserID, Message, PostID) values (?, ?, ?)";
    DB::insert($sql, array($UserID, $Message, $PostID));
}
// Function for updating post and input validation
function update_Post($PostID, $Title, $Message){
    $errors = [];
    // checks if the title is at least 3 characters long 
    //if title is shorter than 3 char it will append "Title needs to be at least 3 characters long."to the errors array
   
    if (strlen($Title) < 3) {
        $errors[] = "Title needs to be at least 3 characters long.";
    }
    // checks if the message is at least 5 words
    //if message is shorter than 5 words it will append "Message must have at least 5 words." to the errors array
    if (str_word_count($Message) < 5) {
        $errors[] = "Message must have at least 5 words.";
    }
    // checks id error array is empty and will procced to update the post
    if (empty($errors)) {
        $date = now(); // Get the current timestamp
        $sql = "update Post set date = ?, title = ?, message = ? where PostID = ?";
        DB::update($sql , array($date, $Title, $Message, $PostID));
    }
    //if error array is not empty it will return the error array
    return $errors;
}
// Function for deleting post and its comments
function delete_Post($PostID) {
    // deleting the comments of the post
    $sql = "delete from Comment where PostID = ?";
    DB::delete($sql, array($PostID));
     // deleting the post
    $sql = "delete from Post where PostID = ?";
    DB::delete($sql , array($PostID));
}




