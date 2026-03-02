<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Phat JR STORE'; ?></title>
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    <!-- Main CSS with Timestamp for Cache Busting -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/style.css?v=<?php echo time(); ?>">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="<?php echo BASE_URL; ?>/" class="logo">Phat <span style="color: #fff;">JR STORE</span></a>
                <div class="nav-links">
                    <a href="<?php echo BASE_URL; ?>/Product/list">Sản phẩm</a>
                    <a href="<?php echo BASE_URL; ?>/Category/list">Danh mục</a>
                    <a href="<?php echo BASE_URL; ?>/Product/add" class="btn btn-primary" style="margin-left: 1.5rem;">+ Thêm mới</a>
                </div>
            </nav>
        </div>
        
        <!-- Quick Category Bar (Yellow Style) -->
        <div class="category-bar">
            <div class="container">
                <div class="category-items">
                    <?php 
                        // Fetch categories if not already provided
                        if (!isset($categories)) {
                            require_once('config/database.php');
                            require_once('app/models/CategoryModel.php');
                            $headerDb = (new Database())->getConnection();
                            $headerModel = new CategoryModel($headerDb);
                            $categories = $headerModel->getCategories();
                        }

                        // Icon mapping
                        $iconMap = [
                            'Điện thoại' => 'smartphone',
                            'Laptop' => 'laptop',
                            'Phụ kiện' => 'headphones',
                            'Smartwatch' => 'watch',
                            'Đồng hồ' => 'clock',
                            'Máy tính bảng' => 'tablet',
                            'Tablet' => 'tablet',
                            'Màn hình' => 'monitor',
                            'Sim, Thẻ cào' => 'sim-card',
                            'Dịch vụ' => 'wrench'
                        ];

                        foreach ($categories as $cat): 
                            $icon = $iconMap[$cat->name] ?? 'package'; // Default icon
                    ?>
                        <a href="<?php echo BASE_URL; ?>/Product/list/<?php echo $cat->id; ?>" class="cat-item">
                            <i data-lucide="<?php echo $icon; ?>"></i>
                            <span><?php echo htmlspecialchars($cat->name); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </header>
    <script>
      lucide.createIcons();
    </script>
    <main class="container">
