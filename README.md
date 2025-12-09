＃COACHTECH お問い合わせフォーム

##環境構築

Dockerビルド

・git clone https://github.com/yuichihomma/contact-form.git
・cd contact-form
・docker compose up -d --build

Laravel環境構築

・docker compose exec php bash
・composer install
・cp .env.example .env   # 必要に応じて環境変数を編集
・php artisan key:generate
・php artisan migrate
・php artisan db:seed

開発環境

・お問い合わせ画面：http://localhost/
・ユーザー登録：http://localhost/register
・phpMyAdmin：http://localhost:8080/

使用技術

・PHP　8.1
・Laravel　8.X
・MySQL:8.0.26
・nginx:1.21.
・Docker / Docker Compose

ER図

![ER図](src/public/images/contact-form.png)


