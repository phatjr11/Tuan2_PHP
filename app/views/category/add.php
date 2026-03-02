<?php $pageTitle = 'Thêm danh mục mới'; include 'app/views/header.php'; ?>

<div class="form-container">
    <h1 class="text-center" style="margin-bottom: 2rem; font-family: var(--font-heading); font-weight: 700;">Danh mục mới</h1>
    
    <form action="<?php echo BASE_URL; ?>/Category/save" method="POST">
        <div class="form-group">
            <label for="name">Tên danh mục</label>
            <input type="text" id="name" name="name" class="form-control" placeholder="Ví dụ: Đồ gia dụng, Thời trang..." required>
        </div>

        <div class="form-group">
            <label for="description">Mô tả ngắn</label>
            <textarea id="description" name="description" class="form-control" rows="3" placeholder="Mô tả đặc điểm của danh mục này..."></textarea>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 2;">Thêm danh mục</button>
            <a href="<?php echo BASE_URL; ?>/Category/list" class="btn" style="flex: 1; background: rgba(255,255,255,0.1); color: #fff; text-align: center;">Hủy</a>
        </div>
    </form>
</div>

<?php include 'app/views/footer.php'; ?>
