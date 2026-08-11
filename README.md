# Bento Lunch Ordering System

# お弁当注文システム

---

# Project Overview

# システム概要

## English

The Bento Lunch Ordering System is a custom WordPress application developed to simplify the daily lunch ordering process for employees. Employees can log in, submit or update lunch orders before the daily cutoff time, and receive confirmation of their submission. Administrators can monitor daily orders, review monthly reports, and export order data as CSV files. 

This project was designed as part of an internship with Yamanashi Jyutaku Kogyo, a manufacturing company that specializes in housing panels. The goal of this project is to digitize their internal bento ordering system.

## 日本語

お弁当注文システムは、社員のお弁当注文業務を効率化するために開発されたWordPress用のカスタムシステムです。社員はログイン後、お弁当を注文し、締切時間までは注文内容を変更できます。管理者は当日の注文一覧や月間レポートを確認し、CSV形式で注文データを出力できます。

このプロジェクトは山梨住宅工業株式会社という住宅パネル専門の製造会社でのインターンシップの一部として作りました。このプロジェクトの目的は山梨住宅工業の弁当発注システムのデジタル化です。

---

# Features

# 主な機能

| English                            | 日本語             |
| ---------------------------------- | --------------- |
| Employee Login                     | 社員ログイン          |
| Daily Lunch Ordering               | お弁当注文           |
| Order Editing Before 8:00 AM       | 午前8時まで注文変更可能    |
| Automatic Order Lock After 8:00 AM | 午前8時以降は注文を自動ロック |
| Administrator Dashboard            | 管理画面            |
| Daily Order Summary                | 当日注文一覧          |
| Monthly Reports                    | 月間レポート          |
| CSV Export                         | CSV出力           |

---

# System Requirements

# 動作環境

## English

* WordPress 6.x
* PHP 8.1 or later
* MySQL or MariaDB
* WordPress Administrator account

## 日本語

* WordPress 6.x
* PHP 8.1以上
* MySQL または MariaDB
* WordPress管理者権限

---

# Files Included

# 提供ファイル

```
company-theme/
│
├── style.css
├── functions.php
├── header.php
├── footer.php
├── index.php
├── 404.php
│
├── page-login.php
├── page-order.php
├── page-confirmation.php
├── page-admin-dashboard.php
├── page-monthly-report.php
│
├── css/
│   └── main.css
│
├── js/
│   └── main.js
│
└── screenshot.png
```

---

# Deliverables

# 納品物

## English

The deployment package includes:

* WordPress theme
* PHP source code
* CSS and JavaScript files
* Installation Guide
* User Guide
* Administrator Guide
* Testing Procedure

## 日本語

納品物には以下が含まれます。

* WordPressテーマ
* PHPソースコード
* CSS・JavaScript
* インストール手順書
* 利用者向け操作説明書
* 管理者向け操作説明書
* テスト手順書

---

# Pre-Deployment Checklist

# 導入前チェックリスト

## English

Before beginning deployment, verify that the following are available:

* WordPress administrator access
* FTP/SFTP or hosting control panel access
* Database backup capability
* Staging environment
* PHP compatibility
* Permission to install themes and plugins

## 日本語

導入前に以下を確認してください。

* WordPress管理者権限
* FTP/SFTPまたはホスティング管理画面へのアクセス
* データベースのバックアップ
* ステージング環境
* PHPバージョンの互換性
* テーマ・プラグインのインストール権限

---

# Developer Responsibilities

# 開発者側で実施する作業

## English

The developer will provide:

* Completed source code
* Installation documentation
* Configuration instructions
* Test procedures
* Initial deployment support

## 日本語

開発者は以下を提供します。

* 完成したソースコード
* インストール手順書
* 初期設定手順
* テスト手順
* 初回導入時のサポート

---

# Company Responsibilities

# 会社側で実施する作業

## English

The company's IT administrator will:

* Back up the existing WordPress website
* Create a staging environment
* Upload the theme
* Install required plugins (if necessary)
* Create required pages
* Configure navigation menus
* Create employee accounts
* Register lunch menu items
* Perform system testing
* Deploy to production

## 日本語

会社側では以下の作業を実施します。

* 現行WordPressサイトのバックアップ取得
* ステージング環境の作成
* テーマのアップロード
* 必要なプラグインのインストール
* 固定ページの作成
* ナビゲーションメニューの設定
* 社員アカウント作成
* お弁当メニュー登録
* 動作確認
* 本番環境へ公開

---

# Deployment Procedure

# 導入手順

## Step 1 – Backup Existing Website

### 手順1 バックアップ取得

Back up:

* WordPress database
* Themes
* Plugins
* Uploads
* wp-content directory

---

WordPressサイトの以下をバックアップしてください。

* データベース
* テーマ
* プラグイン
* アップロードファイル
* wp-contentフォルダ

---

## Step 2 – Create a Staging Environment

### 手順2 ステージング環境作成

Deploy and test the application on a staging server before installing it on the production website.

本番環境へ導入する前に、ステージング環境で十分に動作確認を行ってください。

---

## Step 3 – Upload the Theme

### 手順3 テーマのアップロード

Upload the supplied theme into:

```
wp-content/themes/company-theme
```

Activate the theme through:

Appearance → Themes

---

提供されたテーマを

```
wp-content/themes/company-theme
```

へアップロードし、

**外観 → テーマ**

から有効化してください。

---

## Step 4 – Create Required Pages

### 手順4 固定ページ作成

Create the following pages.

| English                 | 日本語    | URL              |
| ----------------------- | ------ | ---------------- |
| Login                   | ログイン   | /login           |
| Order                   | お弁当注文  | /order           |
| Confirmation            | 注文完了   | /confirmation    |
| Administrator Dashboard | 管理画面   | /admin-dashboard |
| Monthly Report          | 月間レポート | /monthly-report  |

Assign the appropriate page template to each page.

各ページに対応するページテンプレートを設定してください。

---

## Step 5 – Configure Navigation

### 手順5 メニュー設定

Create the navigation menu.

* お弁当注文
* 管理画面
* 月間レポート
* ログアウト

---

## Step 6 – Register Bento Menus

### 手順6 お弁当メニュー登録

Example menu items:

* 鶏の唐揚げ弁当
* 焼き魚弁当
* 豚の生姜焼き弁当
* 野菜弁当
* 日替わり弁当

These menu items automatically appear on the employee ordering page.

登録したメニューは自動的に注文画面へ表示されます。

---

## Step 7 – Create Employee Accounts

### 手順7 社員登録

Create a WordPress user account for every employee.

Provide each employee with:

* Username
* Password

---

社員ごとにWordPressユーザーを作成してください。

各社員へ

* ユーザー名
* パスワード

を配布してください。

---

## Step 8 – Initial Configuration

### 手順8 初期設定

After installation:

1. Activate the theme.
2. Create required pages.
3. Configure navigation menus.
4. Register Bento menu items.
5. Create employee accounts.
6. Verify login.
7. Test order submission.
8. Test administrator dashboard.
9. Test CSV export.
10. Test monthly reporting.

---

インストール後は以下を実施してください。

1. テーマを有効化
2. 固定ページ作成
3. メニュー設定
4. お弁当メニュー登録
5. 社員登録
6. ログイン確認
7. 注文テスト
8. 管理画面確認
9. CSV出力確認
10. 月間レポート確認

---

## Step 9 – Production Deployment

### 手順9 本番環境へ公開

Once testing has been completed successfully, deploy the system to the production server.

動作確認完了後、本番環境へ公開してください。

---

# Daily Operation

# 日常運用

## Employees

### 社員

Before 8:00 AM

* Submit lunch order
* Modify existing order

After 8:00 AM

* Orders are automatically locked

---

午前8時まで

* 注文
* 注文変更

午前8時以降

* 注文は自動的にロックされます

---

## Administrators

### 管理者

Daily:

* Review today's orders
* Confirm totals
* Export CSV if necessary
* Share order list with cafeteria or supplier

---

毎日

* 当日の注文確認
* 集計確認
* CSV出力
* 食堂または業者へ共有

---

# Testing Checklist

# テストチェックリスト

### Employee

* Login
* Submit order
* Edit before 8:00 AM
* Locked after 8:00 AM
* Confirmation page displayed

### 社員

* ログイン
* 注文
* 午前8時まで変更可能
* 午前8時以降変更不可
* 注文完了画面表示

---

### Administrator

* Dashboard
* Daily totals
* Monthly reports
* CSV export

### 管理者

* 管理画面
* 当日集計
* 月間レポート
* CSV出力

---

# Security

# セキュリティ

The system includes:

* WordPress authentication
* Logged-in user verification
* Nonce verification
* Input sanitization
* Automatic order locking

---

本システムでは以下を実装しています。

* WordPress認証
* ログイン確認
* Nonce検証
* 入力値サニタイズ
* 注文ロック

---

# Maintenance

# 保守

## English

Recommended maintenance:

* Keep WordPress updated
* Update plugins
* Backup the database regularly
* Backup uploaded files
* Review employee accounts
* Monitor system security

## 日本語

推奨保守作業

* WordPress更新
* プラグイン更新
* データベースバックアップ
* ファイルバックアップ
* 社員アカウント管理
* セキュリティ確認

---

# Future Improvements

# 今後の改善案

Recommended enhancements:

* Email notifications
* Microsoft Entra ID integration
* Configurable order cutoff time
* Mobile UI improvements
* Automatic daily summary emails
* Calendar integration

---

今後の改善案

* メール通知
* Microsoft Entra ID連携
* 締切時間設定
* モバイルUI改善
* 日次メール送信
* カレンダー連携

---

# Production Deployment Recommendation

# 本番導入に関する推奨事項

## English

This project was developed as a custom WordPress theme to demonstrate the complete functionality of the Bento Lunch Ordering System.

If the company intends to integrate this system into an existing corporate WordPress website, it is recommended to migrate the ordering functionality into a custom WordPress plugin or integrate it into the company's existing theme rather than replacing the current website theme.

This approach allows the company to:

* Preserve the existing website design
* Add lunch ordering as a new feature
* Maintain the ordering system independently
* Simplify future website updates

## 日本語

本システムは、お弁当注文システムの機能を実証するためのカスタムWordPressテーマとして開発されています。

既存の企業Webサイトへ導入する場合は、現在のテーマを置き換えるのではなく、お弁当注文機能をカスタムWordPressプラグインとして実装するか、既存テーマへ統合することを推奨します。

これにより、

* 現在のWebサイトデザインを維持できる
* お弁当注文機能のみを追加できる
* システムを独立して保守できる
* 将来的なWebサイト更新が容易になる

というメリットがあります。

---

# Developer

**Developed by**

Alex Reiter

Internship Project

2026
