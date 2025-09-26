<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller {
    public function index($postId) {
        $post = Post::find($postId);
        if (!$post) return response()->json(['error' => 'Post not found'], 404);

        $comments = Comment::where('post_id', $postId)->with('user')->get();
        return response()->json($comments);
    }

    public function store(Request $request, $postId) {
        $validator = Validator::make($request->all(), [
            'comment' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $comment = Comment::create([
            'comment' => $request->comment,
            'user_id' => $request->user()->id,
            'post_id' => $postId,
        ]);

        return response()->json($comment, 201);
    }

    public function update(Request $request, $id) {
        $comment = Comment::find($id);
        if (!$comment) return response()->json(['error' => 'Comment not found'], 404);

        if ($comment->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $comment->update($request->only('comment'));
        return response()->json($comment);
    }

    public function destroy(Request $request, $id) {
        $comment = Comment::find($id);
        if (!$comment) return response()->json(['error' => 'Comment not found'], 404);

        if ($comment->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $comment->delete();
        return response()->json(['message' => 'Comment deleted successfully']);
    }
}