<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // $posts = Post::create([
    //     'message' => "This is the first post!!",
    // ])
    public function index(){
        $posts = Post::all();
        return view('home', compact('posts'));
    }

    public function store(Request $req){
        $validated = $req->validate([
            'message'=>'string|required|max:255',
        ]);
        auth()->user()->posts()->create($validated);
        return redirect('/')->with('success', 'created successfully');
    }

    public function edit(Post $post){
        $this->authorize('update', $post);
        return view('components.edit',  compact('post'));
    }
    public function update(Request $req, Post $post){
        $this->authorize('update', $post);
        $validated = $req->validate([
            'message'=>'string|required|max:255',
        ]);
        $post->update($validated);
        return redirect('/')->with('success', 'Your post has been updated successfully');
    }

    public function destroy(Post $post){
        $this->authorize('delete', $post);
        $post->delete();
        return redirect('/')->with('success', 'Your post has been deleted successfully');
    }
}
