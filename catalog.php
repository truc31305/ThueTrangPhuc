<?php
require_once __DIR__ . '/../data/mock.php';
$cat = isset($_GET['cat']) ? htmlspecialchars($_GET['cat']) : 'tatca';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$filtered = array_values(array_filter($MOCK_PRODUCTS, function($p) use ($cat, $q){
	$okCat = ($cat === 'tatca') || ($p['category'] === $cat);
	$okQ = $q === '' || stripos($p['name'], $q) !== false;
	return $okCat && $okQ;
}));
?>
<section class="section">
	<h1>Danh mục: <?php echo $cat === 'tatca' ? 'Tất cả' : ucfirst($cat); ?></h1>
	<div class="catalog-toolbar">
		<form method="get" class="filters">
			<input type="hidden" name="page" value="catalog">
			<select name="cat">
				<option value="tatca" <?php echo $cat==='tatca'?'selected':''; ?>>Tất cả</option>
				<option value="truyenthong" <?php echo $cat==='truyenthong'?'selected':''; ?>>Truyền thống</option>
				<option value="cosplay" <?php echo $cat==='cosplay'?'selected':''; ?>>Cosplay</option>
				<option value="diano" <?php echo $cat==='diano'?'selected':''; ?>>Dạ hội</option>
				<option value="sukien" <?php echo $cat==='sukien'?'selected':''; ?>>Biểu diễn/Sự kiện</option>
			</select>
			<input type="text" name="q" placeholder="Tìm kiếm..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
			<button class="btn" type="submit">Lọc</button>
		</form>
	</div>
	<div class="grid products-grid">
		<?php foreach ($filtered as $p): ?>
			<a class="card" href="?page=product&id=<?php echo $p['id']; ?>">
				<div class="card-thumb placeholder"></div>
				<div class="card-body">
					<h3><?php echo htmlspecialchars($p['name']); ?></h3>
					<p class="price">Từ <?php echo number_format($p['pricePerDay'], 0, ',', '.'); ?>₫/ngày</p>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>

