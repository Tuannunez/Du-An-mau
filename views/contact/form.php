<div class="container my-5">
    <style>
        .contact-form {
            max-width: 700px;
            margin: auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 12px;
            background-color: #fdfdfd;
        }

        .contact-form h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .contact-form .form-control {
            margin-bottom: 20px;
        }

        .contact-form button {
            width: 100%;
        }

        .contact-form textarea {
            resize: none;
        }
    </style>
<?php require_once PATH_ROOT . '/views/layouts/header.php'; ?>
    <form class="contact-form" action="?controller=contact&action=handle" method="post">
        <h2>Liên hệ với chúng tôi</h2>
        <input type="text" name="name" class="form-control" placeholder="Họ tên" required>
        <input type="email" name="email" class="form-control" placeholder="Email" required>
        <input type="text" name="subject" class="form-control" placeholder="Chủ đề" required>
        <textarea name="message" class="form-control" placeholder="Nội dung liên hệ" rows="5" required></textarea>
        <button type="submit" class="btn btn-primary">Gửi liên hệ</button>
    </form>
</div>
<?php require_once PATH_ROOT . '/views/layouts/footer.php'; ?>