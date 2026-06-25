<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;

class TagController extends Controller
{
    /** GET /api/tags */
    public function index(): JsonResponse
    {
        $tags = Tag::query()
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderByDesc('articles_count')
            ->get(['id', 'name', 'slug']);

        return response()->json(['items' => $tags]);
    }
}
