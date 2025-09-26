<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller {
    public function index() {
        $posts = Post::with('user')->paginate(10);
        return response()->json($posts);
    }

    public function show($id) {
        $post = Post::with(['user', 'comments.user'])->find($id);
        if (!$post) return response()->json(['error' => 'Post not found'], 404);
        return response()->json($post);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($post, 201);
    }

    public function update(Request $request, $id) {
        $post = Post::find($id);
        if (!$post) return response()->json(['error' => 'Post not found'], 404);

        $post->update($request->only(['title', 'content']));
        return response()->json($post);
    }

    public function destroy($id) {
        $post = Post::find($id);
        if (!$post) return response()->json(['error' => 'Post not found'], 404);

        $post->delete();
        return response()->json(['message' => 'Post deleted successfully']);
    }
}