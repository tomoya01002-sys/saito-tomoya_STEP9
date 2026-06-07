# Cytech EC

Laravelで作成した簡易ECサイトです。GitHub提出用にLaravelプロジェクト全体の構成でまとめています。

## 機能
- ユーザー登録 / ログイン / ログアウト
- 商品一覧表示
- 商品検索（商品名・最低価格・最高価格）
- 商品詳細表示
- お気に入り登録 / 解除
- 商品購入
- マイページ
- 出品商品の登録 / 詳細 / 編集 / 削除
- アカウント編集
- お問い合わせフォーム

## セットアップ

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

## phpMyAdminで実行するSQL

```sql
INSERT INTO companies (company_name, created_at, updated_at)
VALUES ('TNG', NOW(), NOW());
```

ユーザー新規登録後、対象ユーザーに会社IDを設定してください。

```sql
UPDATE users SET company_id = 1 WHERE id = 1;
```

## 注意
`vendor` と `node_modules` は容量が大きいため含めていません。
