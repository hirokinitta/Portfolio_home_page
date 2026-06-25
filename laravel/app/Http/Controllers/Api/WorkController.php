<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Work;
use Illuminate\Http\JsonResponse;

class WorkController extends Controller
{
    /** GET /api/works */
    public function index(): JsonResponse
    {
        $works = Work::query()
            ->published()
            ->get(['id', 'title', 'slug', 'description', 'role', 'tech_stack',
                   'period_from', 'period_to', 'cover_image_url']);

        return response()->json([
            'items' => $works->map(fn ($w) => [
                'id'              => $w->id,
                'title'           => $w->title,
                'slug'            => $w->slug,
                'description'     => $w->description,
                'role'            => $w->role,
                'tech_stack'      => $w->tech_stack ?? [],
                'period_from'     => $w->period_from?->toDateString(),
                'period_to'       => $w->period_to?->toDateString(),
                'cover_image_url' => $w->cover_image_url,
            ]),
        ]);
    }

    /** GET /api/works/{slug} */
    public function show(string $slug): JsonResponse
    {
        $work = Work::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json([
            'id'              => $work->id,
            'title'           => $work->title,
            'description'     => $work->description,
            'role'            => $work->role,
            'tech_stack'      => $work->tech_stack ?? [],
            'period_from'     => $work->period_from?->toDateString(),
            'period_to'       => $work->period_to?->toDateString(),
            'cover_image_url' => $work->cover_image_url,
        ]);
    }
}
