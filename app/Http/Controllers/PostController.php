<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;

class PostController extends Controller
{
   public function index()
   {
      $posts = Post::all();
      return view('posts.index', compact('posts'));
   }

   public function show($id)
   {
      $post = Post::with(['comments', 'tags'])->findOrFail($id);
      $tags = Tag::all();
      return view('posts.show', compact('post', 'tags'));
   }
}
