<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Show the form for creating a new resource.
    */
    public function create()
    {
        return view('posts.create');
    }
        /**
         * Store a newly created resource in storage.
        */                                                  
    public function store(Request $request)
    {
            
        $validated = $request->validate([
            'title' => 'bail|required|unique:posts|max:100',
            'content' => 'bail|required|max:255',
        ]);
                
        Post::create($validated);
                
        return redirect()->route('index')->with('status', 'Post Posted!');
    }
                         
    /**
     * Display a listing of the resource.
    */
    public function index()
    {
        $limit = request()->get('limit'); 
        $posts = Post::limit($limit)->get();
        return view('posts.index', ['posts' => $posts]);
    }
    /**
     * Display the specified resource.
    */
    public function show(Post $post)
    {
        //return $post;
        // $post = Post::find($post);
        return view('posts.show', ['post' => $post]);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        // $post = Post::find($id);

        

        return view('posts.edit', ['post' => $post]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // $post = Post::find($id);

        $validated = $request->validate([
            'title' => 'bail|required|unique:posts|max:100',
            'content' => 'bail|required|max:255',
        ]);

        $post->update($validated);

        return redirect()->route('index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // $post = Post::find($id);
        $post->delete();
        return redirect()->route('index');
    }   
    public function updateStatus(Request $request, Post $post)
    {
        $request->validate([
            'status' => 'required|string|max:255',
        ]);

        $post->status = $request->status;
        $post->save();

        return redirect()->route('show', $post->id);
    }


    public function duplicate(Post $post)
    {
        $newPost=Post::create([
            'title' => 'Copy of ' . $post->title,
            'content' => $post->content,
            'status' => $post->status
        ]);

        return redirect()->route('show', $newPost->id);
    }
}