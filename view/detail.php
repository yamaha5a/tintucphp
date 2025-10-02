<?php /** @var array|null $post */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post ? htmlspecialchars($post['tieu_de']) : 'Không tìm thấy bài viết'; ?></title>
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
        .container { max-width: 760px; margin: 24px auto; padding: 0 16px; }
        .title { font-size: 32px; margin: 8px 0 12px; line-height: 1.2; }
        .meta { font-size: 13px; color: var(--muted); margin-bottom: 16px; }
        .cover-wrap { width: 100%; background: #fff; border:1px solid var(--line); border-radius: 12px; overflow: hidden; display:flex; align-items:center; justify-content:center; }
        .cover { width: 100%; max-height: 440px; object-fit: contain; background: #eef2f7; }
        .content { font-size: 18px; line-height: 1.8; color: #0b1324; margin-top: 18px; }
        .content p { margin: 14px 0; }
        .empty { color: #6b7280; }
        .site-footer { margin-top: 32px; border-top: 1px solid var(--line); background: #fff; }
        .footer-inner { max-width: 1100px; margin: 0 auto; padding: 18px 16px; color: var(--muted); font-size: 14px; display:flex; align-items:center; justify-content:space-between; }
        .footer-links a { color: var(--muted); text-decoration: none; margin-left: 12px; }
        .footer-links a:hover { color: var(--brand); }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="container" style="flex:1 0 auto;">
        <?php if ($post): ?>
            <h1 class="title"><?php echo htmlspecialchars($post['tieu_de']); ?></h1>
            <div class="meta">Ngày đăng: <?php echo htmlspecialchars($post['ngay_dang']); ?></div>
            <?php if (!empty($post['hinh_anh'])): ?>
                <div class="cover-wrap">
                    <img class="cover" src="upload/<?php echo htmlspecialchars($post['hinh_anh']); ?>" alt="">
                </div>
            <?php endif; ?>
            <div class="content"><?php echo nl2br(htmlspecialchars($post['noi_dung'])); ?></div>
        <?php else: ?>
            <p class="empty">Không tìm thấy bài viết.</p>
        <?php endif; ?>
    </div>
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>


