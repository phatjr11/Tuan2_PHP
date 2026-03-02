<?php $pageTitle = 'Sửa sản phẩm'; include 'app/views/header.php'; ?>

<div class="form-container">
    <h1 class="text-center" style="margin-bottom: 2rem; font-family: var(--font-heading); font-weight: 700;">Cập nhật thông tin</h1>
    
    <form action="<?php echo BASE_URL; ?>/Product/update" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product->id; ?>">
        <input type="hidden" name="existing_image" value="<?php echo $product->image; ?>">
        
        <div class="form-group">
            <label for="name">Tên sản phẩm</label>
            <input type="text" id="name" name="name" class="form-control" 
                   value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Mô tả chi tiết</label>
            <textarea id="description" name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div class="form-group">
            <label for="price">Giá sản phẩm (đ)</label>
            <input type="number" id="price" name="price" class="form-control" 
                   value="<?php echo $product->price; ?>" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="category_id">Danh mục</label>
            <select id="category_id" name="category_id" class="form-control" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category->id; ?>" <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="image">Hình ảnh sản phẩm</label>
            <?php if (!empty($product->image)): ?>
                <div style="margin-bottom: 1rem;">
                    <img src="<?php echo BASE_URL . '/' . $product->image; ?>" alt="Product Image" style="max-width: 150px; border-radius: 8px; border: var(--glass-border);">
                </div>
            <?php endif; ?>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 2;">Lưu thay đổi</button>
            <a href="<?php echo BASE_URL; ?>/Product/list" class="btn" style="flex: 1; background: rgba(255,255,255,0.1); color: #fff; text-align: center;">Hủy</a>
        </div>
    </form>
</div>

<?php include 'app/views/footer.php'; ?>