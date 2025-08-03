<style>
    .sendo-footer {
        background-color: #ee1c25;
        color: white;
        padding: 40px 20px 20px;
        font-family: Arial, sans-serif;
        margin-top: 40px;
    }

    .sendo-footer .footer-container {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        max-width: 1200px;
        margin: auto;
    }

    .sendo-footer h4 {
        margin-bottom: 10px;
        font-size: 16px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .sendo-footer p,
    .sendo-footer a {
        font-size: 14px;
        color: white;
        text-decoration: none;
        margin-bottom: 8px;
        display: block;
    }

    .sendo-footer a:hover {
        text-decoration: underline;
    }

    .sendo-footer .footer-bottom {
        text-align: center;
        margin-top: 30px;
        border-top: 1px solid #ffffff33;
        padding-top: 10px;
        font-size: 13px;
        color: #f0f0f0;
    }

    @media (max-width: 768px) {
        .sendo-footer .footer-container {
            flex-direction: column;
            gap: 20px;
        }
    }
</style>

<footer class="sendo-footer">
    <div class="footer-container">
        <div>
            <h4>PTT9 Store</h4>
            <p>Chuyên cung cấp giày bóng đá, áo bóng đá CLB & ĐTQG</p>
            <p>Giá rẻ - Uy tín - Giao hàng toàn quốc</p>
        </div>
        <div>
            <h4>Liên hệ</h4>
            <p>Email: ptt9store@example.com</p>
            <p>Hotline: 0989 123 456</p>
            <p>Địa chỉ: Thanh xá, Phường Thạch Khôi, hải Phòng</p>
        </div>
        <div>
            <h4>Kết nối</h4>
            <a href="#">Facebook</a>
            <a href="#">Zalo Shop</a>
            <a href="#">Tiktok</a>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?= date('Y') ?> PTT9 Store. All rights reserved.
    </div>
</footer>
