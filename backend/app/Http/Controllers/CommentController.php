<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\UseCases\CreateCommentCase;
use App\UseCases\UpdateCommentCase;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCommentRequest $request, CreateCommentCase $case)
    {
        $user = $request->user();
        $data = $request->toData();

        $comment = $case($user, $data);

        return new CommentResource($comment);
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        return new CommentResource($comment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommentRequest $request, Comment $comment, UpdateCommentCase $case)
    {
        $data = $request->toData();

        $result = $case($comment, $data);

        return new CommentResource($result);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Comment $comment)
    {
        $comment->delete();

        return response()->noContent();
    }
}
