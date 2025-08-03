<style>
    .sendo-header {
        background-color: #ee1c25;
        color: white;
        padding: 10px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: Arial, sans-serif;
    }

    .sendo-logo {
        font-size: 24px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .sendo-search-form {
        flex: 1;
        display: flex;
        justify-content: center;
        padding: 0 20px;
    }

    .sendo-search-form input[type="text"] {
        width: 60%;
        padding: 8px 10px;
        border: none;
        border-radius: 4px 0 0 4px;
        font-size: 14px;
    }

    .sendo-search-form button {
        padding: 8px 15px;
        border: none;
        background-color: #c5121a;
        color: white;
        border-radius: 0 4px 4px 0;
        cursor: pointer;
        font-weight: bold;
    }

    .sendo-search-form button:hover {
        background-color: #a50f15;
    }

    .sendo-nav {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 14px;
    }

    .sendo-nav a {
        color: white;
        text-decoration: none;
    }

    .sendo-nav a:hover {
        text-decoration: underline;
    }
</style>

<div class="sendo-header">
    <div class="sendo-logo">
        PTT9 Store
    </div>

    <div class="sendo-search-form">
        <form action="index.php" method="get" style="display: flex; width: 100%;">
            <input type="hidden" name="controller" value="product">
            <input type="hidden" name="action" value="search">
            <input type="text" name="keyword" placeholder="Tìm giày đá bóng, áo CLB..." />
            <button type="submit">Tìm kiếm</button>
        </form>
    </div>

    <div class="sendo-nav">
        <a href="index.php">Trang chủ</a>
        <a href="index.php?controller=product&action=create">Thêm sản phẩm</a>
        <a href="index.php?controller=order&action=cart">Giỏ hàng</a>
        <a href="index.php?controller=contact&action=form">Liên hệ</a>
        <?php if (!empty($_SESSION['user'])): ?>
            <span>Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></span>
            <a href="index.php?controller=user&action=logout">Đăng xuất</a>
        <?php else: ?>
            <a href="index.php?controller=user&action=login">Đăng nhập</a>
            <a href="index.php?controller=user&action=register">Đăng ký</a>
        <?php endif; ?>
    </div>
</div>
