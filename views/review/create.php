<div class="container my-5">
    <style>
        .review-form-wrapper {
            max-width: 600px;
            margin: auto;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 30px;
            background-color: #fafafa;
        }

        .review-form-wrapper h3 {
            text-align: center;
            margin-bottom: 25px;
            color: #222;
        }

        .form-group label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 8px;
            padding: 8px 12px;
        }

        .btn-submit-review {
            margin-top: 20px;
            background-color: #28a745;
            border: none;
            padding: 10px 20px;
            color: white;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-submit-review:hover {
            background-color: #218838;
        }
    </style>

    <div class="review-form-wrapper">
        <h3>Gửi đánh giá sản phẩm</h3>
        <form action="?controller=review&action=store" method="post">
            <input type="hidden" name="product_id" value="<?= $productId ?>">

            <div class="form-group mb-3">
                <label for="username">Tên của bạn</label>
                <input type="text" class="form-control" name="username" id="username" required>
            </div>

            <div class="form-group mb-3">
                <label for="rating">Số sao đánh giá</label>
                <select class="form-control" name="rating" id="rating" required>
                    <option value="">-- Chọn sao --</option>
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?= $i ?>"><?= $i ?> sao</option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="comment">Nội dung đánh giá</label>
                <textarea class="form-control" name="comment" id="comment" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn-submit-review">Gửi đánh giá</button>
        </form>
    </div>
</div>
