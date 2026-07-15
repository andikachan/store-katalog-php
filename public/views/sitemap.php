<?php
header('Content-Type: application/xml; charset=utf-8');

$products = $db->query("SELECT slug, updated_at FROM products WHERE status='active'")->fetchAll();
$categories = $db->query("SELECT slug FROM categories")->fetchAll();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= e(BASE_URL) ?>/</loc><priority>1.0</priority></url>
  <url><loc><?= e(BASE_URL) ?>/produk</loc><priority>0.9</priority></url>
  <url><loc><?= e(BASE_URL) ?>/tentang-kami</loc><priority>0.5</priority></url>
  <url><loc><?= e(BASE_URL) ?>/kontak</loc><priority>0.5</priority></url>
  <?php foreach ($categories as $c): ?>
  <url><loc><?= e(BASE_URL) ?>/kategori/<?= e($c['slug']) ?></loc><priority>0.8</priority></url>
  <?php endforeach; ?>
  <?php foreach ($products as $p): ?>
  <url>
    <loc><?= e(BASE_URL) ?>/produk/<?= e($p['slug']) ?></loc>
    <lastmod><?= date('Y-m-d', strtotime($p['updated_at'])) ?></lastmod>
    <priority>0.7</priority>
  </url>
  <?php endforeach; ?>
</urlset>
