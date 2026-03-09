<?php
require_once 'functions.php';

// Protect admin page
if (!isLoggedIn() || !isAdmin()) {
    header("Location: index.php");
    exit;
}

$message = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if (deleteMenuItem($id)) {
        $message = "Menu item deleted successfully.";
    } else {
        $error = "Failed to delete item.";
    }
}

// Handle Add Item
if (isset($_POST['add_item'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = trim($_POST['category']);
    
    $imagePath = '';
    
    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['image']['tmp_name'];
        $file_name = basename($_FILES['image']['name']);
        
        // Basic validation
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($_FILES['image']['type'], $allowed_types)) {
            $unique_name = time() . '_' . $file_name;
            $upload_dir = 'images/';
            
            // Create dir if not exists
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $destination = $upload_dir . $unique_name;
            
            // Resize Image to 300x300
            list($width, $height, $type) = getimagesize($tmp_name);
            $new_width = 300;
            $new_height = 300;
            $image_p = imagecreatetruecolor($new_width, $new_height);
            
            switch($type) {
                case IMAGETYPE_JPEG:
                    $image = imagecreatefromjpeg($tmp_name);
                    imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
                    imagejpeg($image_p, $destination, 90);
                    break;
                case IMAGETYPE_PNG:
                    $image = imagecreatefrompng($tmp_name);
                    imagealphablending($image_p, false);
                    imagesavealpha($image_p, true);
                    imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
                    imagepng($image_p, $destination);
                    break;
                case IMAGETYPE_WEBP:
                    $image = imagecreatefromwebp($tmp_name);
                    imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
                    imagewebp($image_p, $destination, 90);
                    break;
                default:
                    move_uploaded_file($tmp_name, $destination);
            }
            
            if (file_exists($destination)) {
                $imagePath = $destination;
            } else {
                $error = "Failed to upload and resize image.";
            }

        } else {
            $error = "Invalid image format. Use JPG, PNG, or WEBP.";
        }
    }
    
    if (empty($error)) {
        if (addMenuItem($name, $description, $price, $imagePath, $category)) {
            $message = "Menu item added successfully!";
        } else {
            $error = "Failed to add menu item into database.";
        }
    }
}

$menuItems = getAllMenu();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Black Shawarma Hut</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container nav-container">
            <a href="index.php" class="logo">SHAWARMA HUT ADMIN</a>
            <nav>
                <ul>
                    <li><a href="index.php">View Site</a></li>
                    <li><a href="index.php?logout=true">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container" style="margin-top: 40px; min-height: 70vh;">
        <h1 class="brand-font" style="margin-bottom: 20px;">Admin Dashboard</h1>
        
        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div style="display: flex; gap: 40px; flex-wrap: wrap;">
            <!-- Add Item Form -->
            <div style="flex: 1; min-width: 300px;">
                <h2 class="brand-font" style="margin-bottom: 15px;">Add New Item</h2>
                <form class="form-container" style="margin: 0; max-width: 100%;" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" required>
                            <option value="Chicken">Chicken</option>
                            <option value="Beef">Beef</option>
                            <option value="Vegan">Vegan</option>
                            <option value="Lamb">Lamb</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price (₹)</label>
                        <input type="number" step="0.01" name="price" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Image upload (300x300 recommended)</label>
                        <input type="file" name="image" accept="image/jpeg, image/png, image/webp">
                    </div>
                    <button type="submit" name="add_item" class="btn">Add to Menu</button>
                </form>
            </div>

            <!-- Manage Items Table -->
            <div style="flex: 2; min-width: 500px; overflow-x: auto;">
                <h2 class="brand-font" style="margin-bottom: 15px;">Manage Menu Items</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($menuItems as $item): ?>
                        <tr>
                            <td>
                                <?php if($item['image']): ?>
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="Item">
                                <?php else: ?>
                                    <span>No Img</span>
                                <?php endif; ?>
                            </td>
                            <td><strong class="editable" data-id="<?= $item['id'] ?>" data-field="name" contenteditable="true" title="Click to edit, hit Enter to save"><?= htmlspecialchars($item['name']) ?></strong></td>
                            <td class="editable" data-id="<?= $item['id'] ?>" data-field="category" contenteditable="true" title="Click to edit, hit Enter to save"><?= htmlspecialchars($item['category']) ?></td>
                            <td>₹<span class="editable" data-id="<?= $item['id'] ?>" data-field="price" contenteditable="true" title="Click to edit, hit Enter to save"><?= number_format($item['price'], 2, '.', '') ?></span></td>
                            <td>
                                <a href="?delete=<?= $item['id'] ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($menuItems) === 0): ?>
                        <tr><td colspan="5">No menu items found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <p>&copy; <?= date('Y') ?> Black Shawarma Hut Admin.</p>
        </div>
    </footer>
    <style>
        .editable {
            padding: 5px;
            border: 1px dashed transparent;
            transition: all 0.3s;
            display: inline-block;
            min-width: 50px;
        }
        .editable:hover, .editable:focus {
            border-color: var(--gold-primary);
            background: rgba(255, 255, 255, 0.05);
            outline: none;
        }
        .saving { background: rgba(216, 171, 78, 0.3) !important; color: white; }
        .success-save { background: rgba(40, 167, 69, 0.3) !important; border-color: #28a745 !important; }
        .error-save { background: rgba(220, 53, 69, 0.3) !important; border-color: #dc3545 !important; }
    </style>
    <script>
        document.querySelectorAll('.editable').forEach(el => {
            el.addEventListener('keydown', function(e) {
                // If Enter is pressed, prevent newline and save
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.blur(); // Triggers the save function we will bind next
                }
            });

            // Keep track of original value to prevent unnecessary saves
            el.addEventListener('focus', function() {
                this.setAttribute('data-original', this.innerText.trim());
            });

            el.addEventListener('blur', function() {
                const originalValue = this.getAttribute('data-original');
                const newValue = this.innerText.trim();
                
                if (originalValue !== newValue) {
                    // Update value via AJAX
                    saveEdit(this, newValue);
                }
            });
        });

        function saveEdit(element, newValue) {
            const id = element.getAttribute('data-id');
            const field = element.getAttribute('data-field');

            element.classList.add('saving');
            element.classList.remove('success-save', 'error-save');

            // Strip any accidental HTML tags and condense whitespace
            newValue = newValue.replace(/<[^>]*>?/gm, '');
            newValue = newValue.replace(/\s+/g, ' ').trim();

            const formData = new FormData();
            formData.append('id', id);
            formData.append('field', field);
            formData.append('value', newValue);

            fetch('update_menu.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch(e) {
                    throw new Error("Server returned invalid JSON: " + text);
                }
            }))
            .then(data => {
                element.classList.remove('saving');
                if (data.status === 'success') {
                    element.classList.add('success-save');
                    element.setAttribute('data-original', newValue);
                    setTimeout(() => element.classList.remove('success-save'), 1500);
                } else {
                    element.classList.add('error-save');
                    element.innerText = element.getAttribute('data-original'); // Revert
                    alert("Error: " + data.message);
                }
            })
            .catch(err => {
                element.classList.remove('saving');
                element.classList.add('error-save');
                element.innerText = element.getAttribute('data-original'); // Revert
                alert("Failed to update item!\n" + err.message);
                console.error(err);
            });
        }
    </script>
</body>
</html>
