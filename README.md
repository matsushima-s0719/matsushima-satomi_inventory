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
0. MAMP（またはXAMPP）で Apache と MySQL を起動し、phpMyAdmin でデータベース（例: `inventory_app`）を作成する

1. リポジトリをクローンする
```bash
git clone https://github.com/matsushima-s0719/matsushima-satomi_inventory.git
cd matsushima-satomi_inventory
```

2. 依存パッケージをインストールする
```bash
composer install
npm install
npm run build
```

3. 環境設定ファイル（.env）を作成し、アプリケーションキーを生成する
```bash
cp .env.example .env
php artisan key:generate
```
※ .env ファイルの DB_DATABASE、DB_USERNAME、DB_PASSWORD（必要に応じて DB_PORT）をMAMP/XAMPPの環境に合わせて設定してください。

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_app
DB_USERNAME=root
DB_PASSWORD=root
DB_COLLATION=utf8mb4_unicode_ci
```

4. マイグレーションと初期データを投入する
```bash
php artisan migrate --seed
```

5. 開発サーバーを起動する
```bash
php artisan serve
```

## ログイン情報（テスト用アカウント）
- アカウント1（山田 太郎）
 - メールアドレス: yamada@example.com
 - パスワード: password
- アカウント2（佐藤 花子）
 - メールアドレス: sato@example.com
 - パスワード: password

## 実装した機能一覧
- ユーザー認証機能（ログイン・新規登録・ログアウト）
- 商品管理機能（一覧表示・キーワード/カテゴリ/仕入れ先/要発注検索・詳細表示・登録・編集・消去）
- 入出庫管理機能（入庫・出庫の登録、在庫数の自動更新、現在庫数を超える出庫の制限）
- 入出庫履歴一覧機能（日時・担当者・商品・数量・入庫/出庫区分の表示）
- 発注点アラートの機能（在庫数が発注点以下の商品の強調表示）
- カテゴリ・仕入れ先マスタ管理機能（一覧・登録・編集・削除）

## 工夫したところ・苦労したところ
- **データの整合性を保つための削除制限とトランザクション処理**
  入出庫履歴が紐づく商品や、商品が登録されているカテゴリ・仕入れ先を削除しようとした際に、データベースの外部キー制約画面がそのまま出ないよう、コントローラー側で事前チェックを行い、エラーメッセージでブロックできるようにしました。
  また、入出庫登録時は履歴の追加と、在庫数の更新をトランザクションで囲み、データのズレが起きないようにしました。
- **使う人目線での画面表示・バリデーションの日本語統一**
  ページネーションや、新規登録画面やフォームリクエストのエラーメッセージに英語表記が残っていたため、`lang/ja.json`ファイルを作成し、項目名とメッセージを日本語に統一しました。
- **正常系だけでなく、異常系も意識した入力チェック**
  在庫数がマイナスになる出庫や、フォーム項目名とバリデーションルール・DBカラム名のズレを防ぐため、実際にエラーになる操作パターンを1つずつ試しながらフォームリクエストと画面表示を調整しました。


