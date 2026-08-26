<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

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
    public function store(Request $request, HtmlSanitizerInterface $sanitizer)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:1',
            'content' => 'required|string|min:1',
        ],
        [
            'content.required' => 'Please write some content.',
            'title.required' => 'Please enter a title.'
        ]);

        Post::create([
            'title' => $validated['title'],
            'content' => $sanitizer->sanitize($validated['content']),
            // Replace user id with proper id later
            'user_id' => 1 
        ]);

        return redirect('/')->with('success', 'Post created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post, HtmlSanitizerInterface $sanitizer)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:1',
            'content' => 'required|string|min:1',
        ],
        [
            'title.required' => 'Please enter a title.',
            'content.required' => 'Please write some content.'
        ]);

        $validated['content'] = $sanitizer->sanitize($validated['content']);
        $post->update($validated);

        return redirect('/')->with('success', 'Post updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Post $post)
    {
        $post->delete();
        return redirect('/')->with('success', 'Post deleted');
    }
}
