# 在庫管理システム

## 概要
- 商品の在庫数や入出庫管理をするWebアプリケーションです。
- 仕入れた商品の登録・検索、入庫・出庫の記録、発注点を下回った場合のアラート表示、カテゴリ・仕入先マスタの管理ができます。

## 使用技術・環境
- PHP: 8.2.12
- Laravel: 11.57.1
- データベース: MySQL
- フロントエンド: Bootstrap 5 / Blade

## 環境構築・起動手順
1. リポジトリをクローンする
```bash
git clone https://github.com/matsushima-s0719/matsushima-satomi_inventory.git
cd matsushima-satomi_inventory
```

2. 依存パッケージをインストールする
```bash
composer install
```

3.環境設定ファイル（.env）を作成し、アプリケーションキーを生成する
```bash
cp .env.example .env
php artisan key:generate
```

4.マイグレーションと初期データを投入する
```bash
php artisan migrate --seed
```

5.開発サーバーを起動する
```bash
php artisan serve
```

##ログイン情報（テスト用アカウント）
- メールアドレス: admin@example.com
- パスワード: password



