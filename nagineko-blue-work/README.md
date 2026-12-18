# なぎねこ Blue

青いNロゴに合わせた独立テーマ。元テーマ nagineko-studio を残し、カスタムロゴ・開発実績・問い合わせ機能を継承しています。

独自の配色・レスポンシブ調整は assets/css/blue.css、メイン図案は front-page.php にあります。ロゴは WordPress のカスタムロゴ設定から変更できます。

この環境では新テーマは wp_core Docker volume に配置されています。ローカルファイルを変更した後は、作業ディレクトリから次のコマンドで同期します。

    docker cp wp-content/themes/nagineko-blue/. wordpress-wordpress-1:/var/www/html/wp-content/themes/nagineko-blue/

旧テーマへの復帰は管理画面「外観 → テーマ」から「なぎねこスタジオ」を有効化してください。
