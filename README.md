## Travel Journal
---
旅の記録を、地図と写真で直感的に残せるアプリケーションです。
訪れた場所（経由地）を地図上にピンで表示し、出費や宿泊記録もまとめて管理できます。
バックパッカー向けの「旅のログブック」です。

![alt text](public/images/image_top.png)

## URL
[https://travel-journal-app.com](https://travel-journal-app.com)<br>
ゲストログインボタンから、メールアドレスとパスワードを入力せずにログインできます。

## 使用技術

- **フロントエンド**  
  Blade / Tailwind CSS / Bootstrap / JavaScript
- **バックエンド**  
  PHP 7.4 / Laravel 10
- **データベース**  
  MySQL
- **認証**  
  Laravel Breeze
- **API**  
  Google Maps API
- **開発環境**  
  MAMP

## 機能一覧

- **旅の登録/編集/削除**  
  タイトル、日付、説明文、カバー画像を設定
- **経由地の追加**  
  Google Maps 上でピンを立てて経由地を記録
- **宿泊/費用/訪問地の記録管理**  
  通貨換算機能付き（円換算を自動表示）
- **写真アップロード機能**  
  アルバム表示
- **ユーザー認証**  
  Laravel Breeze を用いたログイン・ログアウト・新規登録
- **マップ表示**  
  Google Maps API によるマーカー・ルート表示対応


![alt text](public/images/image_index.png)

![alt text](public/images/image_show.png)
