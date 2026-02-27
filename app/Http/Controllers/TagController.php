<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class TagController extends Controller
{
   public function attach(Request $request)
   {
      $post = Post::findOrFail($request->post_id);
      $post->tags()->attach($request->tag_id);
      return back();
   }
}
