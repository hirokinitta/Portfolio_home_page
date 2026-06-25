<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Tag;
use App\Models\User;
use App\Models\Work;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin user ──────────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // ── Tags ────────────────────────────────────────────────────────────
        $tagNames = ['Laravel', 'PHP', 'Next.js', 'TypeScript', 'Go', 'MySQL', 'Docker', 'AWS'];
        $tags = collect($tagNames)->map(fn ($name) =>
            Tag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'slug' => Str::slug($name)]
            )
        );

        // ── Sample Articles ─────────────────────────────────────────────────
        $articles = [
            [
                'title'        => 'Laravel 11 で作るポートフォリオ API の設計',
                'slug'         => 'laravel-11-portfolio-api',
                'body'         => '## はじめに\n\nLaravel 11 の新機能と、ポートフォリオ向けの API 設計について解説します。',
                'status'       => 'published',
                'published_at' => now()->subDays(7),
            ],
            [
                'title'        => 'Next.js App Router でポートフォリオサイトを構築する',
                'slug'         => 'nextjs-app-router-portfolio',
                'body'         => '## はじめに\n\nNext.js 14 の App Router を使ったポートフォリオ構築の手順を紹介します。',
                'status'       => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'title'        => 'Go で動的 OG 画像生成サービスを作る',
                'slug'         => 'go-dynamic-og-image',
                'body'         => '## はじめに\n\nGin + gg ライブラリを使った OG 画像生成 API の実装解説です。',
                'status'       => 'draft',
                'published_at' => null,
            ],
        ];

        foreach ($articles as $data) {
            $article = Article::firstOrCreate(['slug' => $data['slug']], $data);
            $article->tags()->syncWithoutDetaching(
                $tags->random(rand(2, 4))->pluck('id')->toArray()
            );
        }

        // ── Sample Works ────────────────────────────────────────────────────
        Work::firstOrCreate(
            ['slug' => 'portfolio-site'],
            [
                'title'       => '個人ポートフォリオサイト',
                'description' => 'Next.js + Laravel + Go で構築した個人ポートフォリオ。SEO最適化・OG画像動的生成・管理画面を実装。',
                'role'        => 'Full Stack Engineer',
                'tech_stack'  => ['Next.js', 'Laravel', 'Go', 'MySQL', 'Docker'],
                'period_from' => now()->subMonths(2)->toDateString(),
                'period_to'   => null,
                'status'      => 'published',
                'sort_order'  => 1,
            ]
        );
    }
}
