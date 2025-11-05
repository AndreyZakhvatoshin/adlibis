<?php

namespace App\Http\Controllers;

use App\Http\Resources\CommentResource;
use App\Http\Resources\NewsResource;
use App\Models\Comment;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Pagination\Cursor;
use Illuminate\Support\Facades\DB;

class NewsController extends Controller
{
    public function show(News $news)
    {
        $rootComments = $news->comments()
            ->whereNull('parent_id')
            ->with(['user:id,name', 'childrenRecursive'])
            ->orderByDesc('created_at')
            ->cursorPaginate(10);

        return response()->json([
            'data' => [
                'news' => new NewsResource($news),
                'comments' => CommentResource::collection($rootComments),
            ],
            'meta' => [
                'next_cursor' => $rootComments->nextCursor()?->encode(),
                'prev_cursor' => $rootComments->previousCursor()?->encode(),
            ]
        ]);
    }
}
