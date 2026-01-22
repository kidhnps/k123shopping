# k123 Shopping 購物車系統

這是一個基於 **Laravel 11** 開發的現代化電子商務平台，具備完整的前後台功能、精美的 UI 設計以及綠界金流整合。

## 🌟 功能特色

### 🎨 前台功能 (Frontend)
*   **極致美學設計**: 採用各種現代化設計元素（Glassmorphism 玻璃擬態、漸層色系、微動畫），提供流暢的用戶體驗。
*   **會員系統**: 
    *   完整註冊/登入流程。
    *   整合 **圖形驗證碼 (Captcha)** 提升安全性。
*   **商品瀏覽**: 
    *   首頁精選商品展示。
    *   商品列表與分頁功能。
*   **購物車系統**: 
    *   加入/移除商品。
    *   即時數量調整與金額計算。
*   **金流整合**: 
    *   完整串接 **綠界金流 (ECPay)** 測試環境。
    *   支援模擬信用卡付款流程。

### 🛠 後台管理 (Admin Panel)
*   **儀表板**: 快速存取各項管理功能。
*   **商品管理**: 
    *   新增、編輯、刪除商品。
    *   圖片上傳功能（支援預覽）。
    *   庫存與上架狀態管理。
*   **分類管理**: 
    *   商品分類的增刪改查 (CRUD)。
*   **帳號安全**: 
    *   管理員密碼變更功能。

## 🚀 技術棧 (Tech Stack)

*   **框架**: PHP Laravel 11
*   **資料庫**: MySQL / MariaDB
*   **前端**: Blade Templates, Vanilla CSS (CSS3 Variables, Flexbox, Grid)
*   **金流**: ECPay SDK
*   **環境**: Docker (Bitnami Laravel Image)

## 📦 安裝說明 (Installation)

### 前置需求
*   Docker & Docker Compose
*   Git

### 快速啟動

1.  **下載專案**
    ```bash
    git clone https://github.com/kidhnps/k123shopping.git
    cd k123shopping
    ```

2.  **啟動 Docker 環境**
    ```bash
    docker-compose up -d
    ```

3.  **環境設定 (首次執行)**
    進入容器並執行必要指令：
    ```bash
    docker exec -it k123shopping_laravel_1 bash
    
    # 容器內執行
    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate --seed
    php artisan storage:link
    exit
    ```

4.  **開始使用**
    打開瀏覽器訪問: `http://localhost:8080`

## 👤 預設帳號

| 角色 | 帳號 (Email) | 密碼 |
|------|--------------|------|
| **管理員** | `yau@k123.tw` | `111` |
| **測試會員** | `customer@k123shopping.com` | `111` |

## 📝 關於作者

**Yauger 練習作品**  
[Yauger 練習](https://yes.k123.tw)

---
© 2026 k123 Shopping. All rights reserved.
