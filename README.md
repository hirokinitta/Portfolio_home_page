# Portfolio Site – Laravel API 基盤

## スタック

| レイヤー | 技術 | 備考 |
|---|---|---|
| フロント | Next.js 14+ | Sprint 3 以降 |
| API | Laravel 11 | Sanctum 認証 |
| DB | MySQL 8.0 | Docker |
| キャッシュ | Redis 7 | Docker |
| OG 画像 | Go + Gin | Sprint 4 |
| ストレージ | Cloudflare R2 | Sprint 2（S3互換・無料枠） |

---

## Sprint 1 セットアップ手順

### 1. Docker 起動（MySQL + Redis）

```bash
cd docker
docker compose up -d
# ヘルスチェック確認
docker compose ps
```

### 2. Laravel セットアップ

```bash
cd laravel

# 依存インストール
composer install

# 環境変数設定
cp .env.example .env
php artisan key:generate
```

`.env` を以下に合わせて編集：

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio
DB_USERNAME=portfolio
DB_PASSWORD=secret

REDIS_HOST=127.0.0.1
REDIS_PORT=6379

# CORS: Next.js dev サーバーを許可
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:3000

# Sprint 2 以降
# RECAPTCHA_SECRET=xxx
# MAIL_ADMIN_ADDRESS=your@email.com
```

### 3. マイグレーション & シーダー

```bash
php artisan migrate
php artisan db:seed        # 開発用サンプルデータ投入
```

### 4. 開発サーバー起動

```bash
php artisan serve          # http://localhost:8000
```

### 5. Pest テスト実行

```bash
php artisan test           # 全テスト
php artisan test --filter="PublicApiTest"
```

---

## ディレクトリ構成

```
portfolio/
├── docker/
│   ├── docker-compose.yml      # MySQL + Redis
│   └── mysql/my.cnf
│
├── laravel/
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   │   ├── ArticleController.php
│   │   │   ├── TagController.php
│   │   │   ├── WorkController.php
│   │   │   └── ContactController.php
│   │   └── Models/
│   │       ├── Article.php
│   │       ├── Tag.php
│   │       ├── Work.php
│   │       └── ContactMessage.php
│   ├── database/
│   │   ├── migrations/         # 5テーブル
│   │   └── seeders/DatabaseSeeder.php
│   ├── routes/api.php          # 公開 + Admin(TODO)
│   └── tests/Feature/
│       └── PublicApiTest.php   # Pest テスト
│
└── openapi/
    └── openapi.yaml            # OpenAPI 3.1
```

---

## API エンドポイント一覧

| Method | Path | 認証 | 説明 |
|---|---|---|---|
| GET | `/api/articles` | - | 記事一覧（タグ絞込・ページング） |
| GET | `/api/articles/{slug}` | - | 記事詳細（関連記事付） |
| GET | `/api/tags` | - | タグ一覧 |
| GET | `/api/works` | - | 実績一覧 |
| GET | `/api/works/{slug}` | - | 実績詳細 |
| POST | `/api/contact` | - | 問い合わせ送信 |
| * | `/api/admin/*` | Sanctum | Sprint 3 で実装 |

---

## Sprint ロードマップ

- **Sprint 1（現在）**: Laravel 基盤・マイグレーション・公開API・Pest テスト
- **Sprint 2**: Next.js フロント（Blog/Works/Contact）・メール通知
- **Sprint 3**: 管理画面（認証・記事CRUD・公開フロー）・デプロイ
- **Sprint 4**: Go OG 画像サービス・Lighthouse 最終調整・初回公開

---

## CORS 設定

`config/cors.php` で Next.js のオリジンを許可：

```php
'allowed_origins' => [
    env('FRONTEND_URL', 'http://localhost:3000'),
],
```

---

## 本番インフラ（AWS不使用・無料枠重視）

| サービス | プロバイダ | 備考 |
|---|---|---|
| フロント | Vercel | 無料枠で十分 |
| Laravel API | Fly.io / Render | 無料枠あり |
| MySQL | PlanetScale / Neon | 無料枠あり |
| Redis | Upstash | 無料枠 10K req/day |
| 画像ストレージ | Cloudflare R2 | 10GB 無料 |
| OG サービス (Go) | Fly.io / Cloud Run | Sprint 4 |
