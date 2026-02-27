<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Tag;

class DatabaseSeeder extends Seeder
{
   public function run(): void
   {

      $post1 = Post::create([
         'title' => 'Перший допис',
         'content' => 'Демонстрація зв’язків hasMany та belongsToMany'
      ]);

      $post2 = Post::create([
         'title' => 'Другий допис',
         'content' => 'Тестування бази даних'
      ]);


      $tag1 = Tag::create(['name' => 'Laravel']);
      $tag2 = Tag::create(['name' => 'PHP']);


      $post1->tags()->attach([$tag1->id, $tag2->id]);
      $post2->tags()->attach($tag2->id);


      Comment::create([
         'body' => 'Корисна інформація!',
         'post_id' => $post1->id
      ]);

      Comment::create([
         'body' => 'Дуже корисна інформація!',
         'post_id' => $post1->id
      ]);
   }
}
