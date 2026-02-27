<!DOCTYPE html>
<html>

<head>
   <title>Дописи</title>
</head>

<body>

   <h1>Всi дописи</h1>

   @foreach($posts as $post)
   <div style="border:1px solid black; margin:10px; padding:10px;">
      <h2>{{ $post->title }}</h2>
      <p>{{ $post->content }}</p>
      <a href="/posts/{{ $post->id }}">Детальніше</a>
   </div>
   @endforeach

</body>

</html>