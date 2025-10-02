<?php /** @var array $posts */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Tin tức</title>
    <style>
        :root { --brand:#0d6efd; --ink:#0f172a; --muted:#64748b; --line:#e2e8f0; --bg:#f8fafc; }
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body { min-height: 100%; display: flex; flex-direction: column; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 0; color: var(--ink); background: var(--bg); }
        a { color: inherit; }
        /* Header */
        header { position: sticky; top: 0; z-index: 10; background: #fff; border-bottom: 1px solid var(--line); box-shadow: 0 4px 16px rgba(2,6,23,.04); }
        .nav { max-width: 1100px; margin: 0 auto; padding: 18px 20px; display: flex; align-items: center; justify-content: space-between; }
        .brand { font-weight: 900; font-size: 22px; letter-spacing: .3px; color: var(--brand); text-decoration: none; }
        .nav a { text-decoration: none; color: var(--ink); margin-left: 18px; font-weight: 600; }
        .nav a:hover { color: var(--brand); }
        /* Layout */
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        /* Hero */
        .hero { display: grid; grid-template-columns: 1.2fr 1fr; gap: 20px; margin-bottom: 28px; }
        .hero-card { background:#fff; border: 1px solid var(--line); border-radius: 12px; overflow: hidden; display: grid; grid-template-rows: 280px 1fr; }
        .hero-img { width:100%; height:100%; object-fit: cover; background:#eef2f7; }
        .hero-body { padding: 16px 18px; }
        .eyebrow { font-size: 12px; color: var(--brand); font-weight: 700; text-transform: uppercase; letter-spacing: .6px; }
        .hero-title { margin: 6px 0 8px; font-size: 24px; line-height: 1.25; }
        .hero-meta { font-size: 12px; color: var(--muted); }
        .hero-excerpt { margin-top: 10px; color: #334155; }
        .hero-body .btn { margin-top: 10px; }
        /* Grid */
        .section-title { margin: 10px 0 14px; font-size: 18px; color: #0b1324; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 18px; }
        .card { border: 1px solid var(--line); border-radius: 12px; overflow: hidden; background: #fff; transition: box-shadow .2s ease; }
        .card:hover { box-shadow: 0 6px 18px rgba(2,6,23,.08); }
        .thumb { width: 100%; height: 150px; object-fit: cover; background: #eef2f7; display: block; }
        .content { padding: 12px 14px; }
        .title { font-size: 16px; margin: 0 0 6px; line-height: 1.35; }
        .meta { font-size: 12px; color: var(--muted); }
        .btn { display: inline-block; padding: 8px 12px; background: var(--brand); color: #fff; border-radius: 999px; text-decoration: none; }
        .site-footer { margin-top: 32px; border-top: 1px solid var(--line); background: #fff; }
        .footer-inner { max-width: 1100px; margin: 0 auto; padding: 18px 16px; color: var(--muted); font-size: 14px; display:flex; align-items:center; justify-content:space-between; }
        .footer-links a { color: var(--muted); text-decoration: none; margin-left: 12px; }
        .footer-links a:hover { color: var(--brand); }
        @media (max-width: 860px){ .hero { grid-template-columns: 1fr; } .hero-card{ grid-template-rows: 220px 1fr; } }
    </style>
 </head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="container" style="flex:1 0 auto;">
        <?php
            $featured = null; $more = $posts;
            if (!empty($posts)) { $featured = $posts[0]; $more = array_slice($posts, 1); }
        ?>
        <?php if ($featured): ?>
            <section class="hero">
                <article class="hero-card">
                    <div>
                        <?php if (!empty($featured['hinh_anh'])): ?>
                            <img class="hero-img" src="upload/<?php echo htmlspecialchars($featured['hinh_anh']); ?>" alt="">
                        <?php else: ?>
                            <div class="hero-img"></div>
                        <?php endif; ?>
                    </div>
                    <div class="hero-body">
                        <div class="eyebrow">Nổi bật</div>
                        <h1 class="hero-title"><?php echo htmlspecialchars($featured['tieu_de']); ?></h1>
                        <div class="hero-meta">Ngày đăng: <?php echo htmlspecialchars($featured['ngay_dang']); ?></div>
                        <p class="hero-excerpt"><?php echo htmlspecialchars(mb_strimwidth($featured['noi_dung'], 0, 160, '...')); ?></p>
                        <a class="btn" href="index.php?action=detail&id=<?php echo (int)$featured['id']; ?>">Đọc tiếp</a>
                    </div>
                </article>
            </section>
        <?php endif; ?>

        <h3 class="section-title">Mới nhất</h3>
        <div class="grid">
            <?php if (!empty($more)) : ?>
                <?php foreach ($more as $post): ?>
                    <article class="card">
                        <?php if (!empty($post['hinh_anh'])): ?>
                            <img class="thumb" src="upload/<?php echo htmlspecialchars($post['hinh_anh']); ?>" alt="">
                        <?php else: ?>
                            <div class="thumb"></div>
                        <?php endif; ?>
                        <div class="content">
                            <h3 class="title"><?php echo htmlspecialchars($post['tieu_de']); ?></h3>
                            <div class="meta"><?php echo htmlspecialchars($post['ngay_dang']); ?></div>
                            <a class="btn" href="index.php?action=detail&id=<?php echo (int)$post['id']; ?>">Đọc tiếp</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Chưa có bài viết.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>


