<!DOCTYPE html>
<html>

<head>
   <title>{{ $post->title }}</title>
</head>

<body>

   <a href="/">Назад</a>

   <h1>{{ $post->title }}</h1>
   <p>{{ $post->content }}</p>

   <hr>

   <h2>Теги</h2>
   @foreach($post->tags as $tag)
   <span style="background:lightgray; padding:5px;">
      {{ $tag->name }}
   </span>
   @endforeach

   <form method="POST" action="/attach-tag">
      @csrf
      <input type="hidden" name="post_id" value="{{ $post->id }}">
      <select name="tag_id">
         @foreach($tags as $tag)
         <option value="{{ $tag->id }}">{{ $tag->name }}</option>
         @endforeach
      </select>
      <button type="submit">Додати тег</button>
   </form>

   <hr>

   <h2>Коментарі</h2>
   @foreach($post->comments as $comment)
   <div style="border:1px solid gray; margin:5px; padding:5px;">
      {{ $comment->body }}
   </div>
   @endforeach

   <form method="POST" action="/comments">
      @csrf
      <input type="hidden" name="post_id" value="{{ $post->id }}">
      <textarea name="body" required></textarea>
      <br>
      <button type="submit">Додати коментар</button>
   </form>

</body>

</html>