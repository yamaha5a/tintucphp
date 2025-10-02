<?php /** @var string|null $message */ /** @var string|null $error */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Thêm bài viết</title>
    <style>
        :root { --brand:#0d6efd; --ink:#0f172a; --muted:#64748b; --line:#e2e8f0; --bg:#f8fafc; }
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body { min-height: 100%; display: flex; flex-direction: column; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 0; color: var(--ink); background: var(--bg); }
        header { background:#fff; border-bottom:1px solid var(--line); box-shadow: 0 4px 16px rgba(2,6,23,.04); }
        .nav { max-width: 1000px; margin: 0 auto; padding: 16px 18px; display:flex; align-items:center; justify-content:space-between; }
        .brand { font-weight: 900; font-size: 20px; color: var(--brand); text-decoration: none; }
        .nav a { color: var(--ink); text-decoration: none; margin-left: 16px; font-weight: 600; }
        .wrap { max-width: 800px; margin: 24px auto; padding: 0 16px; flex:1 0 auto; }
        h1 { font-size: 22px; margin: 0 0 14px; }
        form { background:#fff; border:1px solid var(--line); border-radius: 12px; padding: 16px; }
        .row { margin-bottom: 12px; }
        label { display:block; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], textarea { width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:8px; font: inherit; }
        textarea { min-height: 180px; line-height: 1.6; }
        .hint { font-size: 12px; color: var(--muted); }
        .actions { display:flex; gap:10px; margin-top: 10px; }
        .btn { padding:10px 14px; border:none; background:var(--brand); color:#fff; border-radius:999px; cursor:pointer; font-weight:700; }
        .msg { margin-bottom: 12px; padding: 10px 12px; border-radius: 8px; }
        .ok { background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; }
        .err { background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }
        footer { border-top:1px solid var(--line); background:#fff; padding: 16px; text-align:center; color: var(--muted); }
    </style>
</head>
<body>
    <header>
        <div class="nav">
            <a class="brand" href="../index.php">Admin</a>
            <div>
                <a href="../index.php">Bảng điều khiển</a>
                <a href="../index.php?action=add">Thêm bài viết</a>
                <a href="../../index.php">Xem trang</a>
            </div>
        </div>
    </header>
    <div class="wrap">
        <h1>Thêm bài viết</h1>
        <?php if (!empty($message)): ?><div class="msg ok"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="msg err"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="row">
                <label for="tieu_de">Tiêu đề</label>
                <input type="text" id="tieu_de" name="tieu_de" required>
            </div>
            <div class="row">
                <label for="noi_dung">Nội dung</label>
                <textarea id="noi_dung" name="noi_dung" required></textarea>
                <div class="hint">Có thể dán văn bản dài; xuống dòng sẽ tự hiển thị.</div>
            </div>
            <div class="row">
                <label for="hinh_anh">Hình ảnh</label>
                <input type="file" id="hinh_anh" name="hinh_anh" accept="image/*">
            </div>
            <div class="actions">
                <button class="btn" type="submit">Lưu bài viết</button>
            </div>
        </form>
    </div>
    <footer>© <?php echo date('Y'); ?> Admin</footer>
</body>
</html>


