<?php $pageTitle = 'Danh sách danh mục'; include 'app/views/header.php'; ?>

<div class="hero-section text-center">
    <h1 class="page-title">Quản lý danh mục</h1>
    <p class="text-muted">Tổ chức sản phẩm của bạn theo các nhóm phù hợp.</p>
</div>

<div class="glass-panel" style="padding: 2rem; border-radius: var(--radius-lg);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="color: var(--text-main); margin: 0;">Tất cả danh mục</h2>
        <a href="<?php echo BASE_URL; ?>/Category/add" class="btn btn-primary">+ Thêm mới</a>
    </div>

    <?php if (empty($categories)): ?>
        <p class="text-center text-muted">Chưa có danh mục nào.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; color: var(--text-main);">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); text-align: left;">
                        <th style="padding: 1rem;">ID</th>
                        <th style="padding: 1rem;">Tên danh mục</th>
                        <th style="padding: 1rem;">Mô tả</th>
                        <th style="padding: 1rem; text-align: right;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <td style="padding: 1rem;"><?php echo $category->id; ?></td>
                            <td style="padding: 1rem; font-weight: 600;"><?php echo htmlspecialchars($category->name); ?></td>
                            <td style="padding: 1rem; color: var(--text-muted);"><?php echo htmlspecialchars($category->description); ?></td>
                            <td style="padding: 1rem; text-align: right;">
                                <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                    <a href="<?php echo BASE_URL; ?>/Category/edit/<?php echo $category->id; ?>" 
                                       class="btn btn-sm" style="background: rgba(255,255,255,0.1); color: #fff;">Sửa</a>
                                    <a href="<?php echo BASE_URL; ?>/Category/delete/<?php echo $category->id; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Xóa danh mục sẽ ảnh hưởng đến các sản phẩm thuộc danh mục này. Bạn có chắc chắn?');">Xóa</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div style="margin-top: 2rem;">
    <a href="<?php echo BASE_URL; ?>/" class="btn" style="background: rgba(255,255,255,0.05); color: #fff;">&larr; Quay lại trang chủ</a>
</div>

<?php include 'app/views/footer.php'; ?>
