<?php

namespace Modules\CMS\Http\Controllers\Web;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CMS\Entities\Comment;
use Modules\CMS\Entities\Post;
use Modules\CMS\Enums\CommentStatus;

class PostCommentController extends Controller
{

    public function all()
    {
        $comments = Comment::where('entity_type', Post::class)->get();
        return $comments;
    }

    public function index(Post $post)
    {
        $comments = $post->comments()->get();
        return $comments->toArray();
    }

    public function store(Request $request)
    {
        //
    }

    public function edit(Comment $comment)
    {
        return $comment;
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy(Comment $comment)
    {
        $comment->update(['status' => CommentStatus::Trash->value]);
        return redirect()->route('cms.posts.comments.all')->with('success', 'کامنت با موفقیت به زباله دان افزوده شد!');
    }
}
