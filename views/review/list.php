<div class="container my-5">
    <style>
        .review-section {
            max-width: 800px;
            margin: auto;
        }

        .review-section h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #222;
        }

        .review-card {
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            background-color: #fff;
        }

        .review-card strong {
            color: #333;
        }

        .review-card .stars {
            color: #ffc107;
        }

        .review-card p {
            margin: 10px 0;
        }

        .review-card small {
            color: #999;
        }
    </style>

    <div class="review-section">
        <h3>Đánh giá sản phẩm</h3>

        <?php if (empty($reviews)): ?>
            <p>Chưa có đánh giá nào cho sản phẩm này.</p>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <strong><?= htmlspecialchars($review['username']) ?></strong>
                    <div class="stars">
                        <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                            ★
                        <?php endfor; ?>
                    </div>
                    <p><?= htmlspecialchars($review['comment']) ?></p>
                    <small><?= $review['created_at'] ?></small>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
