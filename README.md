# naginecoHP

なぎねこWebサイトのWordPressテーマとDocker Compose構成です。

## ソース構成

- `wp-content/themes/nagineko-studio/`: 元テーマ。Composeでマウントする対象。
- `wp-content/themes/nagineko-blue/`: Blueテーマと検証コード。
- `nagineko-blue-work/`: 最新の作業用Blueテーマ。DNMSページ、記事、ヘッダー・フッターの更新を含みます。
- `compose.yml` / `Caddyfile`: WordPress・MariaDB・Caddyの構成。

各テーマは別の状態として保存しています。本番の有効テーマはDocker volume内にあるため、このリポジトリへのpushだけでは本番サイトは更新されません。

## 環境の準備

1. `.env.example` を `.env` にコピーし、パスワードを設定します。
2. `Caddyfile` のドメイン・メールアドレスを環境に合わせて設定します。
3. `docker compose up -d` を実行します。

Composeは `nagineko-studio` をマウントします。Blueテーマを使用する場合は対象テーマをWordPressへ配置し、管理画面で有効化してください。各テーマのREADMEも参照してください。

認証情報、DB、アップロード画像などの実行時データ、バックアップは含みません。新規環境に既存の投稿や設定を復元する場合は別途移行が必要です。
