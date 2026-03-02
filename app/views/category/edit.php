<?php $pageTitle = 'Sửa danh mục'; include 'app/views/header.php'; ?>

<div class="form-container">
    <h1 class="text-center" style="margin-bottom: 2rem; font-family: var(--font-heading); font-weight: 700;">Cập nhật danh mục</h1>
    
    <form action="<?php echo BASE_URL; ?>/Category/update" method="POST">
        <input type="hidden" name="id" value="<?php echo $category->id; ?>">
        
        <div class="form-group">
            <label for="name">Tên danh mục</label>
            <input type="text" id="name" name="name" class="form-control" 
                   value="<?php echo htmlspecialchars($category->name); ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Mô tả ngắn</label>
            <textarea id="description" name="description" class="form-control" rows="3"><?php echo htmlspecialchars($category->description); ?></textarea>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 2;">Lưu thay đổi</button>
            <a href="<?php echo BASE_URL; ?>/Category/list" class="btn" style="flex: 1; background: rgba(255,255,255,0.1); color: #fff; text-align: center;">Hủy</a>
        </div>
    </form>
</div>

<?php include 'app/views/footer.php'; ?>
