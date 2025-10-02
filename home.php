<?php if (isset($_GET['registered']) && $_GET['registered'] == '1') { ?>
	<div class="alert alert-success">Tạo tài khoản hoàn tất! Vui lòng đăng nhập.</div>
	<script>
		document.addEventListener('DOMContentLoaded', function(){
			var t = document.querySelector('[data-auth-toggle]');
			if (t) { t.click(); }
		});
	</script>
<?php } ?>
<section class="hero">
	<div class="hero-content" style="display:grid;grid: template columns 1.2em;fr .8fr;gap:20px;align-items:center">
		<div>
			<h1>Thuê trang phục đẹp cho mọi sự kiện</h1>
			<p>Đa dạng phong cách: hiện đại, truyền thống, cosplay... Giao nhanh, giá tốt.</p>
			<a href="?page=catalog" class="btn btn-primary">Khám phá ngay</a>
		</div>
		<div class="card" style="overflow:hidden;border-radius:12px;max-width:400px;margin:0 auto">
			<img src="assets/images/baner_cuahang.jpg" alt="Banner cửa hàng" style="width:100%;height: 500px;px;object-fit:cover">
		</div>
	</div>
</section>

<section class="section">
	<h2>Danh mục nổi bật</h2>
	<div class="grid categories-grid">
		<a class="card" href="?page=catalog&cat=truyenthong">
			<div class="card-thumb placeholder"></div>
			<div class="card-body">
				<h3>Trang phục truyền thống</h3>
			</div>
		</a>
		<a class="card" href="?page=catalog&cat=cosplay">
			<div class="card-thumb placeholder"></div>
			<div class="card-body">
				<h3>Cosplay</h3>
			</div>
		</a>
		<a class="card" href="?page=catalog&cat=diano">
			<div class="card-thumb placeholder"></div>
			<div class="card-body">
				<h3>Dạ hội</h3>
			</div>
		</a>
		<a class="card" href="?page=catalog&cat=sukien">
			<div class="card-thumb placeholder"></div>
			<div class="card-body">
				<h3>Biểu diễn/Sự kiện</h3>
			</div>
		</a>
	</div>
</section>

<section class="section">
	<h2>Gallery theo chủ đề</h2>
	<?php
		$themes = [
			['title' => 'Váy cưới (Wedding)', 'keywords' => 'wedding,bride,dress,bridal'],
			['title' => 'Áo dài (Traditional)', 'keywords' => 'ao+dai,vietnamese,traditional,dress'],
			['title' => 'Vest – Suit (Gentlemen)', 'keywords' => 'men,suit,vest,gentlemen,formal'],
			['title' => 'Dạ hội (Party)', 'keywords' => 'evening,gown,party,dress,ball'],
			['title' => 'Kỷ yếu – Cosplay (Student & Cosplay)', 'keywords' => 'cosplay,anime,costume,student,graduation']
		];
	?>
	<?php foreach ($themes as $theme): ?>
		<h3><?php echo $theme['title']; ?></h3>
		<div class="grid products-grid">
			<?php for ($i=1;$i<=12;$i++): ?>
				<div class="card">
					<div class="card-thumb">
						<img src="https://source.unsplash.com/featured/600x400/?<?php echo urlencode($theme['keywords']); ?>&sig=<?php echo $i; ?>" alt="<?php echo htmlspecialchars($theme['title']); ?>" style="width:100%;height:100%;object-fit:cover">
					</div>
				</div>
			<?php endfor; ?>
		</div>
	<?php endforeach; ?>
</section>

<?php require_once __DIR__ . '/../data/mock.php'; ?>
<section class="section">
	<h2>Sản phẩm nổi bật</h2>
	<div class="grid products-grid">
		<?php foreach (array_slice($MOCK_PRODUCTS, 0, 8) as $p): ?>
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

