<?php $pageTitle = 'Chi tiết sản phẩm'; include 'app/views/header.php'; ?>

<div style="margin-bottom: 2rem;">
    <a href="<?php echo BASE_URL; ?>/Product/list" class="btn" style="background: rgba(255,255,255,0.05); color: #fff;">&larr; Quay lại danh sách</a>
</div>

<div class="glass-panel" style="border-radius: var(--radius-lg); overflow: hidden; display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; padding: 2rem;">
    
    <!-- Product Image Section -->
    <div style="border-radius: var(--radius-md); overflow: hidden; background: rgba(0,0,0,0.2); border: var(--glass-border);">
        <?php 
            $imagePath = $product->image;
            if (!empty($imagePath) && file_exists($imagePath)) {
                $imgSrc = BASE_URL . '/' . $imagePath;
            } else {
                $imgSrc = 'https://via.placeholder.com/600x600/1e293b/94a3b8?text=No+Image';
            }
        ?>
        <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($product->name); ?>" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>

    <!-- Product Info Section -->
    <div style="display: flex; flex-direction: column; justify-content: center;">
        <div style="margin-bottom: 1rem;">
            <span style="background: var(--primary-gradient); padding: 0.4rem 1rem; border-radius: 100px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
                <?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại'); ?>
            </span>
        </div>

        <h1 style="font-family: var(--font-heading); font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem; line-height: 1.2;">
            <?php echo htmlspecialchars($product->name); ?>
        </h1>

        <div style="font-size: 2rem; font-weight: 800; color: #d8b4fe; margin-bottom: 2rem;">
            <?php echo number_format($product->price, 0, ',', '.'); ?> đ
        </div>

        <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid rgba(255,255,255,0.05); margin-bottom: 2.5rem;">
            <h3 style="font-size: 1.1rem; margin-bottom: 0.75rem; color: #fff;">Mô tả sản phẩm</h3>
            <p style="color: var(--text-muted); line-height: 1.8; font-size: 1.05rem;">
                <?php echo nl2br(htmlspecialchars($product->description)); ?>
            </p>
        </div>

        <div style="display: flex; gap: 1rem;">
            <a href="<?php echo BASE_URL; ?>/Product/edit/<?php echo $product->id; ?>" class="btn btn-primary" style="flex: 1; text-align: center;">Chỉnh sửa sản phẩm</a>
            <a href="<?php echo BASE_URL; ?>/Product/delete/<?php echo $product->id; ?>" 
               class="btn btn-danger" 
               style="flex: 1; text-align: center;"
               onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">Xóa sản phẩm</a>
        </div>
    </div>
</div>

<div style="margin-top: 4rem;">
    <h2 style="font-family: var(--font-heading); margin-bottom: 2rem;">Thông số kỹ thuật</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem;">
        <div class="glass-panel" style="padding: 1.5rem; border-radius: var(--radius-md);">
            <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Mã thiết bị</div>
            <div style="font-weight: 600;">PRD-00<?php echo $product->id; ?></div>
        </div>
        <div class="glass-panel" style="padding: 1.5rem; border-radius: var(--radius-md);">
            <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Trạng thái</div>
            <div style="font-weight: 600; color: #4ade80;">Sẵn hàng</div>
        </div>
        <div class="glass-panel" style="padding: 1.5rem; border-radius: var(--radius-md);">
            <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">Vận chuyển</div>
            <div style="font-weight: 600;">Toàn quốc</div>
        </div>
    </div>
</div>

<?php include 'app/views/footer.php'; ?>
