<?php

use App\Models\Article;
use App\Models\Tag;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// ══════════════════════════════════════════════════════════════════════════════
// Articles
// ══════════════════════════════════════════════════════════════════════════════

describe('GET /api/articles', function () {

    it('returns only published articles', function () {
        Article::factory()->published()->count(3)->create();
        Article::factory()->draft()->count(2)->create();

        $response = $this->getJson('/api/articles');

        $response->assertOk()
            ->assertJsonCount(3, 'items')
            ->assertJsonStructure([
                'items' => [['id', 'title', 'slug', 'excerpt', 'tags', 'published_at']],
                'pagination' => ['total', 'per_page', 'current_page', 'last_page'],
            ]);
    });

    it('filters articles by tag slug', function () {
        $tag = Tag::factory()->create(['slug' => 'laravel']);
        Article::factory()->published()->count(2)->create()->each(
            fn ($a) => $a->tags()->attach($tag)
        );
        Article::factory()->published()->count(3)->create(); // other tags

        $this->getJson('/api/articles?tag=laravel')
            ->assertOk()
            ->assertJsonCount(2, 'items');
    });

    it('paginates correctly', function () {
        Article::factory()->published()->count(15)->create();

        $this->getJson('/api/articles?per_page=5')
            ->assertOk()
            ->assertJsonPath('pagination.total', 15)
            ->assertJsonPath('pagination.last_page', 3);
    });

});

describe('GET /api/articles/{slug}', function () {

    it('returns published article with related', function () {
        $article = Article::factory()->published()->create();

        $this->getJson("/api/articles/{$article->slug}")
            ->assertOk()
            ->assertJsonStructure(['id', 'title', 'body', 'tags', 'published_at', 'related']);
    });

    it('returns 404 for draft article', function () {
        $article = Article::factory()->draft()->create();

        $this->getJson("/api/articles/{$article->slug}")
            ->assertNotFound();
    });

    it('returns 404 for non-existent slug', function () {
        $this->getJson('/api/articles/not-exist')
            ->assertNotFound();
    });

});

// ══════════════════════════════════════════════════════════════════════════════
// Works
// ══════════════════════════════════════════════════════════════════════════════

describe('GET /api/works', function () {

    it('returns published works only', function () {
        Work::factory()->published()->count(2)->create();
        Work::factory()->draft()->count(1)->create();

        $this->getJson('/api/works')
            ->assertOk()
            ->assertJsonCount(2, 'items');
    });

});

// ══════════════════════════════════════════════════════════════════════════════
// Contact
// ══════════════════════════════════════════════════════════════════════════════

describe('POST /api/contact', function () {

    it('stores a valid contact message', function () {
        $this->postJson('/api/contact', [
            'name'    => 'テスト太郎',
            'email'   => 'test@example.com',
            'message' => 'お問い合わせの本文です。よろしくお願いします。',
        ])->assertCreated()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('contact_messages', ['email' => 'test@example.com']);
    });

    it('silently ignores honeypot-filled requests', function () {
        $this->postJson('/api/contact', [
            'name'    => 'Bot',
            'email'   => 'bot@spam.com',
            'message' => 'spam',
            'website' => 'http://spam.example.com',  // honeypot filled
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseMissing('contact_messages', ['email' => 'bot@spam.com']);
    });

    it('validates required fields', function () {
        $this->postJson('/api/contact', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message']);
    });

    it('rejects invalid email', function () {
        $this->postJson('/api/contact', [
            'name'    => 'テスト',
            'email'   => 'not-an-email',
            'message' => '本文テスト',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['email']);
    });

    it('rejects message that is too short', function () {
        $this->postJson('/api/contact', [
            'name'    => 'テスト',
            'email'   => 'test@example.com',
            'message' => 'hi',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['message']);
    });

});
