<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
  
    public function latestID(){
        $posts = $this->info();
        $highestPost = 0;

        foreach($posts as $post){
              
              if($highestPost < $post['id'] ){
                $highestPost = $post['id'];
              }

        }

          return view('post.latest',['highestID' => $highestPost]);
    }

    public function index(){
        $posts = $this->info();
        return view('posts.index',["posts" => $posts ]);
    }

    public function show($id){
        $posts = $this->info();

       foreach($posts as $post){
            if($post['id'] == $id){
                return view('posts.show' , ['posts' => $posts]);
        }
       }

        return "Not found";
    }

      private function info(){

        return [
            [
                "id" => 1 ,
                "Title" => "The great man",
                "excerpt" => "Short preview" ,
                "content" => "Full content"
            ]
            ];
    }
}
