<div class="container my-5">
    <style>
        .cart-title {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            font-size: 28px;
        }

        .cart-table th, .cart-table td {
            vertical-align: middle !important;
            text-align: center;
        }

        .cart-table img {
            max-width: 60px;
        }

        .cart-actions {
            margin-top: 20px;
            text-align: right;
        }

        .cart-empty {
            text-align: center;
            font-style: italic;
            color: #888;
        }
    </style>

    <h2 class="cart-title">Giỏ hàng của bạn</h2>

    <?php if (!empty($cart)): ?>
        <form action="?controller=order&action=submitOrder" method="post">
            <table class="table table-bordered cart-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Sản phẩm</th>
                        <th>Hình ảnh</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Tổng</th>
                        <th>Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $total = 0;
                        foreach ($cart as $index => $item):
                            $itemTotal = $item['price'] * $item['quantity'];
                            $total += $itemTotal;
                    ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>"></td>
                            <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($itemTotal, 0, ',', '.') ?>đ</td>
                            <td>
                                <a href="?controller=order&action=removeFromCart&id=<?= $item['id'] ?>" onclick="return confirm('Xóa sản phẩm này?')" class="btn btn-sm btn-danger">X</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Tổng tiền</td>
                        <td colspan="2" class="text-danger fw-bold"><?= number_format($total, 0, ',', '.') ?>đ</td>
                    </tr>
                </tbody>
            </table>
            <div class="cart-actions">
                <button type="submit" class="btn btn-success">Đặt hàng</button>
            </div>
        </form>
    <?php else: ?>
        <p class="cart-empty">Chưa có sản phẩm nào trong giỏ hàng.</p>
    <?php endif; ?>
</div>
