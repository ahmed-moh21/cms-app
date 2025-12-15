<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::where('is_published', 'published')->paginate(5);

        return view('posts.index', compact('posts'));
    }

    public function showAll()
    {
        $posts = Post::where('is_published', 'published')->get();

        return view('posts.user', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * 
     */
    public function store(Request $request)
    {

        $image = $request->file('post_image')->getClientOriginalName();
        $path = $request->file('post_image')->storeAs('posts', $image, 'public');
        $post = new Post();
        $post->title = $request->title;
        $post->post_image = $path;
        $post->category = $request->category;
        $post->is_published = $request->is_published;
        $post->description = $request->description;
        $post->user_id = auth()->user()->id;
        $post->save();

        return redirect()->route('dashboard')->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function userPost($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.userpost', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(Post $post, $id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        if ($request->hasFile('post_image')) {
            $file = $request->file('post_image');
            $imageName = $file->getClientOriginalName();
            $filePath = $file->storeAs('posts', $imageName, 'public');
            $post->post_image = str_replace('public/', '', $filePath);
        }
        $post->title = $request->input('title');
        $post->category = $request->input('category');
        $post->is_published = $request->input('is_published');
        $post->description = $request->input('description');

        $post->save();

        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post,$id)
    {
        Post::findOrFail($id)->delete();
        return redirect()->route('posts.index');
    }

    public function postCreated($id){
        $posts = Post::where('user_id', auth()->user()->id)->get();
        return view('posts.myposts', compact('posts'));
    }
    
    
    
    public function uploadImage(Request $request) {
        $request->validate(['file' => 'required|image']);
    
        $path = $request->file('file')->store('posts', 'public'); 
        $url = url("storage/$path"); 
    
        return response()->json([
            'location' => $url 
        ]);
    }
}
