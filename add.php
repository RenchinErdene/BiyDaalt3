<?php
// add_car.php
require_once 'config.php';
requireLogin();

$user = getCurrentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_name = trim($_POST['car_name']);
    $car_brand = trim($_POST['car_brand']);
    $car_year = intval($_POST['car_year']);
    $category = $_POST['category'];
    $description = trim($_POST['description']);
    
    // Validate inputs
    if (empty($car_name) || empty($car_brand) || empty($car_year) || empty($category)) {
        $error = 'Please fill in all required fields';
    } elseif ($car_year < 1900 || $car_year > date('Y') + 1) {
        $error = 'Please enter a valid year';
    } elseif (!isset($_FILES['car_image']) || $_FILES['car_image']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please upload a car image';
    } else {
        // Handle file upload
        $file = $_FILES['car_image'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file['type'], $allowed_types)) {
            $error = 'Only JPG, PNG and GIF images are allowed';
        } elseif ($file['size'] > $max_size) {
            $error = 'Image size must be less than 5MB';
        } else {
            // Create uploads directory if it doesn't exist
            $upload_dir = 'uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('car_') . '.' . $extension;
            $filepath = $upload_dir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                // Insert into database
                $conn = getDBConnection();
                $stmt = $conn->prepare("INSERT INTO cars (user_id, car_name, car_brand, car_year, category, description, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("issssss", $user['id'], $car_name, $car_brand, $car_year, $category, $description, $filepath);
                
                if ($stmt->execute()) {
                    $success = 'Car added successfully! <a href="my_cars.php" style="color: #3c3; text-decoration: underline;">View your cars</a>';
                    // Clear form
                    $_POST = [];
                } else {
                    $error = 'Failed to add car to database';
                    unlink($filepath); // Delete uploaded file
                }
                
                $stmt->close();
                $conn->close();
            } else {
                $error = 'Failed to upload image';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Your Car - Legendary Autos</title>
    <link rel="icon" type="image/jpg" href="favicon.jpg">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Trebuchet MS', Arial, sans-serif;
            background: #111;
            color: #eee;
            background-image: url("background1.jpg");
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 700px;
            margin: 40px auto;
            background: rgba(17, 17, 17, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
            padding: 40px;
            animation: slideIn 0.5s ease-out;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        h1 {
            color: #fff;
            margin-bottom: 10px;
            font-size: 32px;
        }
        
        .subtitle {
            color: #aaa;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .back-link {
            display: inline-block;
            color: #fff;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 500;
            transition: opacity 0.3s ease;
        }
        
        .back-link:hover {
            opacity: 0.8;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #ccc;
            font-weight: 500;
            font-size: 14px;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #fff;
            background: rgba(255, 255, 255, 0.15);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        select option {
            background: #222;
            color: #fff;
        }
        
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }
        
        .file-input-label {
            display: block;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px dashed rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #ccc;
        }
        
        .file-input-label:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: #fff;
        }
        
        .image-preview {
            margin-top: 15px;
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            display: none;
        }
        
        .btn {
            padding: 14px 30px;
            background: linear-gradient(135deg, #fff 0%, #ddd 100%);
            color: #111;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .error {
            background: rgba(255, 68, 68, 0.2);
            color: #ff4444;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #ff4444;
            font-size: 14px;
        }
        
        .success {
            background: rgba(68, 255, 68, 0.2);
            color: #44ff44;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #44ff44;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Back to Home</a>
        
        <h1>🚗 Add Your Car</h1>
        <p class="subtitle">Share your amazing car with the community</p>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="car_name">Car Name *</label>
                <input type="text" id="car_name" name="car_name" required 
                       placeholder="e.g., Mustang GT"
                       value="<?php echo isset($_POST['car_name']) ? htmlspecialchars($_POST['car_name']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="car_brand">Brand *</label>
                <input type="text" id="car_brand" name="car_brand" required 
                       placeholder="e.g., Ford"
                       value="<?php echo isset($_POST['car_brand']) ? htmlspecialchars($_POST['car_brand']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="car_year">Year *</label>
                <input type="number" id="car_year" name="car_year" required 
                       min="1900" max="<?php echo date('Y') + 1; ?>"
                       placeholder="e.g., 1969"
                       value="<?php echo isset($_POST['car_year']) ? htmlspecialchars($_POST['car_year']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="category">Category *</label>
                <select id="category" name="category" required>
                    <option value="">Select a category</option>
                    <option value="tuner" <?php echo (isset($_POST['category']) && $_POST['category'] === 'tuner') ? 'selected' : ''; ?>>Tuner</option>
                    <option value="muscle" <?php echo (isset($_POST['category']) && $_POST['category'] === 'muscle') ? 'selected' : ''; ?>>Muscle</option>
                    <option value="luxury" <?php echo (isset($_POST['category']) && $_POST['category'] === 'luxury') ? 'selected' : ''; ?>>Luxury</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" 
                          placeholder="Tell us about your car..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="car_image">Car Image *</label>
                <div class="file-input-wrapper">
                    <input type="file" id="car_image" name="car_image" accept="image/*" required onchange="previewImage(event)">
                    <label for="car_image" class="file-input-label">
                        📷 Click to upload image
                    </label>
                </div>
                <img id="preview" class="image-preview" alt="Preview">
            </div>
            
            <button type="submit" class="btn">Add Car</button>
        </form>
    </div>
    
    <script>
        function previewImage(event) {
            const preview = document.getElementById('preview');
            const file = event.target.files[0];
            const label = document.querySelector('.file-input-label');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    label.textContent = file.name;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>