<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index ()
    {
        //get all posts from models
        $posts = Post::latest()->get();

        //return view with data
        return view('posts', compact('posts'));

    }

    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required'
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //create post
        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        //return response
        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data' => $post
        ]);
    }

    public function show(Post $post)
    {
        //return response
        return response()->json([
            'success' => true,
            'message' => 'Detail Data Post',
            'data' => $post
        ]);
    }

    public function update(Request $request, Post $post)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required'
        ]);
        
        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //create post
        $post->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        //return response
        return response()->json([
            'success' => true,
            'message' => 'Data successfully updated',
            'data' => $post
        ]);
    }

    public function destroy($id)
    {
        //find post by id
        $post = Post::find($id);

        if ($post) {
            //delete post
            $post->delete();

            //return response
            return response()->json([
                'success' => true,
                'message' => 'Data successfully deleted',
                'data' => [
                    'id' => $id
                ]
            ]);
        }

        //return response if not found
        return response()->json([
            'success' => false,
            'message' => 'Data not found'
        ], 404);
    }
}
