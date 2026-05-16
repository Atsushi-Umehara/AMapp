# AMapp

勤怠管理アプリです。

---

## 環境構築

### 1. リポジトリをクローン

```bash
git clone <リポジトリURL>
```

### 2. Dockerコンテナを起動

```bash
docker-compose up -d --build
```

### 3. PHPコンテナに入る

```bash
docker-compose exec php bash
```

### 4. パッケージをインストール

```bash
composer install
```

### 5. .env を作成

```bash
cp .env.example .env
```

### 6. アプリキーを作成

```bash
php artisan key:generate
```

### 7. マイグレーション・シーディング

```bash
php artisan migrate:fresh --seed
```

---

## 使用技術

- PHP 8.1
- Laravel 8
- MySQL 8.0
- nginx
- Docker

---

## URL

- 開発環境：http://localhost
- phpMyAdmin：http://localhost:8080

---

## テスト用アカウント

### 管理者

- メールアドレス：admin@test.com
- パスワード：password

### 一般ユーザー

- メールアドレス：testuser03@example.com
- パスワード：password

---

## メール認証について

メール認証は `MAIL_MAILER=log` を利用しています。  
認証メールは以下のログファイルで確認できます。

```bash
storage/logs/laravel.log
```
