<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
@auth
<p>welcom to our blog</p>
<form action="/logout" method="POST">
@csrf
<button>logout</button>
</form>
   <div style="border:5px solid blue;">
        <h2>create new post</h2>
        <form action="/posts" method="POST">
            @csrf
            <input type="text" name="title" placeholder="title">
            <textarea name="body" placeholder="body"></textarea>
            <button>save post</button> 
    </form>
    </div>
    <div style="border:5px solid blue;">
        <h2>all post<h2>
            @foreach($posts as $post)
            <div style="background-color:gray;margin:10px;padding:10px;">
               <h3>{{$post['title']}}</h3>
                <p>{{$post['body']}}</p>
                </div>
            @endforeach
    </div>
@else
<div style="border:5px solid blue;">
        <h2>Register New User</h2>
        <form action="/register" method="POST">
            @csrf
            <input type="text" name="name" placeholder="name">
            <input type="email" name="email" placeholder="email">
            <input type="password" name="password" placeholder="password">
            <input type="submit" value="register">
</form>
    </div>  
    {{--- login ---}}
    <div style="border:5px solid blue;">
        <h2>Login</h2>
        <form action="/login" method="POST">
            @csrf
            <input  name="loginname" type="text" placeholder="name">
            <input name="loginpassword" type="password" placeholder="password">
            <button>login</button>
</form>
    </div>
@endauth
    </body>
</html>