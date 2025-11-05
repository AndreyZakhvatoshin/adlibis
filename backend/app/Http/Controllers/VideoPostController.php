<?php

namespace App\Http\Controllers;

use App\Http\Resources\CommentResource;
use App\Http\Resources\VideoPostResource;
use App\Models\VideoPost;

class VideoPostController extends Controller
{
    public function show(VideoPost $videoPost)
    {
        $rootComments = $videoPost->comments()
            ->whereNull('parent_id')
            ->with(['user:id,name', 'childrenRecursive'])
            ->orderByDesc('created_at')
            ->cursorPaginate(10);

        return response()->json([
            'data' => [
                'video_post' => new VideoPostResource($videoPost),
                'comments' => CommentResource::collection($rootComments),
            ],
            'meta' => [
                'next_cursor' => $rootComments->nextCursor()?->encode(),
                'prev_cursor' => $rootComments->previousCursor()?->encode(),
            ]
        ]);
    }
}
