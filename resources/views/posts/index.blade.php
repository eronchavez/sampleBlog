<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SIMPLE BLOG</title>
</head>
<body>
    @foreach ($posts as $post)
        <a href="post/{{$post['id']}}">
            <h1>{{$post['Title']}}</h1>
        </a>
        <p>{{$post['excerpt']}}</p>
    @endforeach
    
</body>
</html>