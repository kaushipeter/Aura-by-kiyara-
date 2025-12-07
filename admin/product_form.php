<?php
include '../includes/auth.php';
requireAdmin();
include '../includes/db.php';

$product = null;
$isEdit = false;
$error = '';
$success = '';

if (isset($_GET['id'])) {
    $isEdit = true;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = '';
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/jpg', 'image/png'];
        $fileType = $_FILES['image']['type'];
        
        if (in_array($fileType, $allowed)) {
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'product_' . time() . '_' . uniqid() . '.' . $extension;
            $uploadPath = '../assets/images/' . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                $image = 'assets/images/' . $filename;
            } else {
                $error = 'Failed to upload image';
            }
        } else {
            $error = 'Only JPG and PNG images are allowed';
        }
    } elseif ($isEdit && $product) {
        $image = $product['image'];
    }
    
    if (!$error) {
        if ($isEdit && $product) {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, image = ? WHERE id = ?");
            $stmt->execute([$name, $description, $price, $image, $product['id']]);
            $success = 'Product updated successfully!';
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $image]);
            $success = 'Product added successfully!';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $isEdit ? 'Edit' : 'Add'; ?> Product - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-container { max-width: 600px; margin: 50px auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; color: #555; font-weight: 500; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-submit { background: #8B7355; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-cancel { background: #6c757d; color: white; padding: 12px 30px; border: none; border-radius: 5px; text-decoration: none; display: inline-block; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        
        .upload-area {
            border: 2px dashed #8B7355;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            background: #f9f6f3;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-area:hover, .upload-area.dragover {
            background: #f0ebe6;
            border-color: #6d5a44;
        }
        .upload-area i {
            font-size: 48px;
            color: #8B7355;
            margin-bottom: 15px;
        }
        .upload-area p {
            color: #666;
            margin: 10px 0;
        }
        .preview-image {
            max-width: 200px;
            margin-top: 15px;
            border-radius: 5px;
        }
        #imageInput {
            display: none;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="form-container">
        <h2 style="color: #8B7355; margin-bottom: 20px;"><?php echo $isEdit ? 'Edit' : 'Add New'; ?> Product</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" rows="4" required><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label>Price (Rs.) *</label>
                <input type="number" step="0.01" name="price" value="<?php echo $product['price'] ?? ''; ?>" required max="1000">
            </div>
            <div class="form-group">
                <label>Product Image * (JPG or PNG only)</label>
                <div class="upload-area" id="uploadArea" onclick="document.getElementById('imageInput').click()">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p><strong>Click to upload</strong> or drag and drop</p>
                    <p style="font-size: 12px;">JPG or PNG (Max 5MB)</p>
                </div>
                <input type="file" id="imageInput" name="image" accept=".jpg,.jpeg,.png" <?php echo !$isEdit ? 'required' : ''; ?>>
                <div id="preview"></div>
                <?php if ($isEdit && $product && $product['image']): ?>
                    <p style="margin-top: 10px; color: #666;">Current image:</p>
                    <img src="../<?php echo htmlspecialchars($product['image']); ?>" class="preview-image">
                <?php endif; ?>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-submit"><?php echo $isEdit ? 'Update' : 'Add'; ?> Product</button>
                <a href="products.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
    
    <script>
        const uploadArea = document.getElementById('uploadArea');
        const imageInput = document.getElementById('imageInput');
        const preview = document.getElementById('preview');
        
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        // Highlight drop area
        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => uploadArea.classList.add('dragover'), false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('dragover'), false);
        });
        
        // Handle dropped files
        uploadArea.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            imageInput.files = files;
            handleFiles(files);
        }
        
        // Handle file selection
        imageInput.addEventListener('change', function() {
            handleFiles(this.files);
        });
        
        function handleFiles(files) {
            if (files.length > 0) {
                const file = files[0];
                if (file.type.match('image/jpeg') || file.type.match('image/png')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.innerHTML = '<img src="' + e.target.result + '" class="preview-image">';
                    };
                    reader.readAsDataURL(file);
                } else {
                    alert('Please select a JPG or PNG image');
                }
            }
        }
    </script>
</body>
</html>
