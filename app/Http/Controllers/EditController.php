<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class EditController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Post $post)
    {

        $validated = $request->validate([
            'message'=>'string|max:255|required',
        ]);
        $post->message = $validated['message'];
        $post->save();
        return redirect('/')->with('success', 'Post have been updated successfully!!');
    }
}
