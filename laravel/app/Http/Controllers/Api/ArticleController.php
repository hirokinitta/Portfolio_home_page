<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * GET /api/articles
     * 公開済み記事一覧（ページング、タグ絞り込み）
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'tag'     => ['nullable', 'string', 'max:100'],
            'page'    => ['nullable', 'integer', 'min:1'],
            'per_page'=> ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = Article::query()
            ->published()
            ->with(['tags', 'category'])
            ->select(['id', 'category_id', 'title', 'slug', 'excerpt', 'og_theme', 'published_at']);

        if ($tag = $request->string('tag')->value()) {
            $query->withTag($tag);
        }

        $perPage = (int) $request->input('per_page', 12);
        $articles = $query->paginate($perPage);

        return response()->json([
            'items'      => $articles->map(fn ($a) => [
                'id'           => $a->id,
                'title'        => $a->title,
                'slug'         => $a->slug,
                'excerpt'      => $a->excerpt,
                'tags'         => $a->tags->map->only(['name', 'slug']),
                'category'     => $a->category?->only(['name', 'slug']),
                'published_at' => $a->published_at?->toIso8601String(),
            ]),
            'pagination' => [
                'total'        => $articles->total(),
                'per_page'     => $articles->perPage(),
                'current_page' => $articles->currentPage(),
                'last_page'    => $articles->lastPage(),
            ],
        ]);
    }

    /**
     * GET /api/articles/{slug}
     * 記事詳細（関連記事3件付き）
     */
    public function show(string $slug): JsonResponse
    {
        $article = Article::query()
            ->published()
            ->with(['tags', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Article::query()
            ->published()
            ->whereHas('tags', fn ($q) =>
                $q->whereIn('tags.id', $article->tags->pluck('id'))
            )
            ->where('id', '!=', $article->id)
            ->select(['id', 'title', 'slug', 'excerpt', 'published_at'])
            ->limit(3)
            ->get();

        return response()->json([
            'id'           => $article->id,
            'title'        => $article->title,
            'body'         => $article->body,
            'excerpt'      => $article->excerpt,
            'og_theme'     => $article->og_theme,
            'tags'         => $article->tags->map->only(['name', 'slug']),
            'category'     => $article->category?->only(['name', 'slug']),
            'published_at' => $article->published_at?->toIso8601String(),
            'related'      => $related->map(fn ($r) => [
                'title'        => $r->title,
                'slug'         => $r->slug,
                'excerpt'      => $r->excerpt,
                'published_at' => $r->published_at?->toIso8601String(),
            ]),
        ]);
    }
}
