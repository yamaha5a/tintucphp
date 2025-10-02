<?php /** @var array $posts */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách bài viết</title>
    <style>
        :root { --brand:#0d6efd; --ink:#0f172a; --muted:#64748b; --line:#e2e8f0; --bg:#f8fafc; }
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body { min-height: 100%; display: flex; flex-direction: column; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 0; color: var(--ink); background: var(--bg); }
        a { color: inherit; }
        header { position: sticky; top: 0; z-index: 10; background: #fff; border-bottom: 1px solid var(--line); box-shadow: 0 4px 16px rgba(2,6,23,.04); }
        .nav { max-width: 1100px; margin: 0 auto; padding: 18px 20px; display: flex; align-items: center; justify-content: space-between; }
        .brand { font-weight: 900; font-size: 22px; letter-spacing: .3px; color: var(--brand); text-decoration: none; }
        .nav a { text-decoration: none; color: var(--ink); margin-left: 18px; font-weight: 600; }
        .nav a:hover { color: var(--brand); }
        .container { max-width: 1000px; margin: 24px auto; padding: 0 16px; }
        .list { display: grid; gap: 16px; }
        .item { background:#fff; border:1px solid var(--line); border-radius: 12px; display:grid; grid-template-columns: 200px 1fr; gap:16px; overflow:hidden; }
        .thumb { width: 100%; height: 140px; object-fit: cover; background:#eef2f7; display:block; }
        .body { padding: 12px 14px; }
        .title { font-size: 18px; margin: 0 0 6px; }
        .meta { font-size: 12px; color: var(--muted); margin-bottom: 6px; }
        .excerpt { font-size: 14px; color: #334155; }
        .btn { display:inline-block; padding:8px 12px; background:var(--brand); color:#fff; border-radius:999px; text-decoration:none; margin-top:10px; }
        .site-footer { margin-top: 32px; border-top: 1px solid var(--line); background: #fff; }
        .footer-inner { max-width: 1100px; margin: 0 auto; padding: 18px 16px; color: var(--muted); font-size: 14px; display:flex; align-items:center; justify-content:space-between; }
        .footer-links a { color: var(--muted); text-decoration: none; margin-left: 12px; }
        .footer-links a:hover { color: var(--brand); }
        @media (max-width: 720px){ .item{ grid-template-columns: 1fr; } .thumb{ height: 180px; } }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="container" style="flex:1 0 auto;">
        <h2>Danh sách bài viết</h2>
        <?php if (!empty($posts)) : ?>
            <div class="list">
                <?php foreach ($posts as $post): ?>
                    <article class="item">
                        <?php if (!empty($post['hinh_anh'])): ?>
                            <img class="thumb" src="upload/<?php echo htmlspecialchars($post['hinh_anh']); ?>" alt="">
                        <?php else: ?>
                            <div class="thumb"></div>
                        <?php endif; ?>
                        <div class="body">
                            <h3 class="title"><?php echo htmlspecialchars($post['tieu_de']); ?></h3>
                            <div class="meta">Ngày đăng: <?php echo htmlspecialchars($post['ngay_dang']); ?></div>
                            <p class="excerpt"><?php echo htmlspecialchars(mb_strimwidth($post['noi_dung'], 0, 150, '...')); ?></p>
                            <a class="btn" href="index.php?action=detail&id=<?php echo (int)$post['id']; ?>">Đọc tiếp</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Chưa có bài viết.</p>
        <?php endif; ?>
    </div>
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>


