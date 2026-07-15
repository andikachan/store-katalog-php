<?php
require_once __DIR__ . '/../../app/models/Product.php';
require_once __DIR__ . '/../../app/models/Category.php';

$productModel = new Product($db);
$categoryModel = new Category($db);
$categories = $categoryModel->withCounts();

$activeCategory = $_GET['category'] ?? '';
$params = [
    'category'  => $activeCategory,
    'min_price' => $_GET['min_price'] ?? null,
    'max_price' => $_GET['max_price'] ?? null,
    'size'      => $_GET['size'] ?? null,
    'color'     => $_GET['color'] ?? null,
    'brand'     => $_GET['brand'] ?? null,
    'sort'      => $_GET['sort'] ?? '',
    'page'      => $_GET['page'] ?? 1,
    'q'         => $_GET['q'] ?? null,
];
$result = $productModel->filter($params);

$categoryLabel = 'Semua Produk';
foreach ($categories as $c) {
    if ($c['slug'] === $activeCategory) $categoryLabel = $c['name'];
}

$pageTitle = $categoryLabel . ' — ' . setting('site_name');
$pageDescription = 'Jelajahi koleksi ' . strtolower($categoryLabel) . ' premium di ' . setting('site_name') . '.';
$canonicalPath = $_SERVER['REQUEST_URI'];
include __DIR__ . '/partials/header.php';

function qs(array $override): string
{
    $params = array_merge($_GET, $override);
    $params = array_filter($params, fn($v) => $v !== null && $v !== '');
    return '?' . http_build_query($params);
}
?>

<div class="container">
  <div class="breadcrumb"><a href="/">Beranda</a> / <?= e($categoryLabel) ?></div>
</div>

<section class="section" style="padding-top:0;">
  <div class="container catalog-layout">
    <aside class="filters-panel">
      <form method="GET" action="/produk" id="filter-form">
        <?php if (!empty($_GET['q'])): ?><input type="hidden" name="q" value="<?= e($_GET['q']) ?>"><?php endif; ?>
        <div class="filter-group">
          <h4>Kategori</h4>
          <label class="filter-option"><input type="radio" name="category" value="" <?= $activeCategory === '' ? 'checked' : '' ?> onchange="this.form.submit()"> Semua</label>
          <?php foreach ($categories as $c): ?>
            <label class="filter-option">
              <input type="radio" name="category" value="<?= e($c['slug']) ?>" <?= $activeCategory === $c['slug'] ? 'checked' : '' ?> onchange="this.form.submit()">
              <?= e($c['name']) ?> (<?= (int)$c['product_count'] ?>)
            </label>
          <?php endforeach; ?>
        </div>
        <div class="filter-group">
          <h4>Harga</h4>
          <div class="price-inputs">
            <input type="number" name="min_price" placeholder="Min" value="<?= e($_GET['min_price'] ?? '') ?>">
            <input type="number" name="max_price" placeholder="Max" value="<?= e($_GET['max_price'] ?? '') ?>">
          </div>
          <button type="submit" class="btn btn-outline" style="margin-top:14px; width:100%;">Terapkan</button>
        </div>
        <div class="filter-group">
          <h4>Ukuran</h4>
          <?php foreach (['S','M','L','XL','XXL'] as $sz): ?>
            <label class="filter-option"><input type="radio" name="size" value="<?= $sz ?>" <?= ($_GET['size'] ?? '') === $sz ? 'checked' : '' ?> onchange="this.form.submit()"> <?= $sz ?></label>
          <?php endforeach; ?>
        </div>
      </form>
    </aside>

    <div>
      <div class="catalog-toolbar">
        <span class="result-count"><?= $result['total'] ?> Produk</span>
        <form method="GET" action="/produk" id="sort-form">
          <?php foreach ($_GET as $k => $v) { if ($k !== 'sort') echo '<input type="hidden" name="'.e($k).'" value="'.e($v).'">'; } ?>
          <select name="sort" onchange="this.form.submit()">
            <option value="" <?= empty($_GET['sort']) ? 'selected' : '' ?>>Terbaru</option>
            <option value="price_asc" <?= ($_GET['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Harga Termurah</option>
            <option value="price_desc" <?= ($_GET['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
          </select>
        </form>
      </div>

      <?php if ($result['items']): ?>
        <div class="product-grid">
          <?php foreach ($result['items'] as $p): include __DIR__ . '/partials/product-card.php'; endforeach; ?>
        </div>
        <?php if ($result['pages'] > 1): ?>
        <div class="pagination">
          <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
            <?php if ($i === $result['page']): ?>
              <span class="active"><?= $i ?></span>
            <?php else: ?>
              <a href="<?= qs(['page' => $i]) ?>"><?= $i ?></a>
            <?php endif; ?>
          <?php endfor; ?>
        </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="empty-state">
          <span class="eyebrow">Kosong</span>
          <h3>Tidak ada produk yang cocok dengan filter ini.</h3>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
