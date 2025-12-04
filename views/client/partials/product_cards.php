<?php if (empty($data)) : ?>
	<div class="col-12">
		<p>Không có sản phẩm nào.</p>
	</div>
<?php else: ?>
	<?php foreach ($data as $item): ?>
		<div class="col-md-3 mb-4">
			<div class="card h-100 shadow-sm">

				<?php 
					$img = !empty($item['image']) 
						? BASE_ASSETS_UPLOADS . $item['image'] 
						: 'https://via.placeholder.com/300';
				?>

				<img src="<?= $img ?>" 
					 class="card-img-top" 
					 alt="<?= htmlspecialchars($item['name']) ?>" 
					 style="object-fit:cover; height:180px;">

				<div class="card-body d-flex flex-column">
					<h5 class="card-title" style="font-size:1rem">
						<?= htmlspecialchars($item['name']) ?>
					</h5>

					<p class="card-text text-muted mb-2" style="font-size:.9rem">
						<?= htmlspecialchars($item['cat_name'] ?? '') ?>
					</p>

					<p class="card-text fw-bold mt-auto">
						<?= isset($item['price']) 
							? number_format($item['price'], 0, ',', '.') . '₫' 
							: 'Liên hệ' ?>
					</p>

					<a href="<?= BASE_URL . '?action=detali-product&id=' . $item['id'] ?>" 
					   class="btn btn-sm btn-primary mt-2">
					   Xem chi tiết
					</a>
				</div>

			</div>
		</div>
	<?php endforeach; ?>
<?php endif; ?>
