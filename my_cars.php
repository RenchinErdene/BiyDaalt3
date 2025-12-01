<?php
// my_cars.php
require_once 'config.php';
requireLogin();

$user = getCurrentUser();
$success = '';
$error = '';

// Handle car deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $car_id = intval($_GET['delete']);
    $conn = getDBConnection();
    
    // First get the image path
    $stmt = $conn->prepare("SELECT image_path FROM cars WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $car_id, $user['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $car = $result->fetch_assoc();
        
        // Delete from database
        $stmt = $conn->prepare("DELETE FROM cars WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $car_id, $user['id']);
        
        if ($stmt->execute()) {
            // Delete image file
            if (file_exists($car['image_path'])) {
                unlink($car['image_path']);
            }
            $success = 'Car deleted successfully!';
        } else {
            $error = 'Failed to delete car';
        }
    }
    
    $stmt->close();
    $conn->close();
    
    // Redirect to remove the delete parameter
    header('Location: my_cars.php' . ($success ? '?success=1' : ''));
    exit();
}

if (isset($_GET['success'])) {
    $success = 'Car deleted successfully!';
}

// Fetch user's cars
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM cars WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$result = $stmt->get_result();
$cars = [];
while ($row = $result->fetch_assoc()) {
    $cars[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cars - Car Showcase</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header h1 {
            color: #333;
            font-size: 32px;
        }
        
        .header-actions {
            display: flex;
            gap: 15px;
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            font-size: 14px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .success {
            background: #efe;
            color: #3c3;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #3c3;
        }
        
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }
        
        .car-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }
        
        .car-card:hover {
            transform: translateY(-5px);
        }
        
        .car-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }
        
        .car-info {
            padding: 20px;
        }
        
        .car-name {
            font-size: 22px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }
        
        .car-brand {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .car-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .car-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #eee;
            margin-bottom: 15px;
        }
        
        .car-year {
            color: #999;
            font-weight: 600;
            font-size: 13px;
        }
        
        .car-date {
            color: #999;
            font-size: 12px;
        }
        
        .car-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-delete {
            flex: 1;
            padding: 10px;
            background: #ff4444;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-delete:hover {
            background: #cc0000;
            transform: translateY(-2px);
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .empty-state h2 {
            font-size: 32px;
            color: #333;
            margin-bottom: 15px;
        }
        
        .empty-state p {
            color: #666;
            font-size: 18px;
            margin-bottom: 25px;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .header-actions {
                flex-direction: column;
            }
            
            .gallery {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚗 My Cars</h1>
            <div class="header-actions">
                <a href="add_car.php" class="btn btn-primary">+ Add New Car</a>
                <a href="index.php" class="btn btn-secondary">View Gallery</a>
            </div>
        </div>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if (count($cars) > 0): ?>
            <div class="gallery">
                <?php foreach ($cars as $car): ?>
                    <div class="car-card">
                        <img src="<?php echo htmlspecialchars($car['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($car['car_name']); ?>" 
                             class="car-image">
                        <div class="car-info">
                            <h3 class="car-name"><?php echo htmlspecialchars($car['car_name']); ?></h3>
                            <div class="car-brand"><?php echo htmlspecialchars($car['car_brand']); ?></div>
                            <p class="car-description"><?php echo htmlspecialchars($car['description']); ?></p>
                            <div class="car-meta">
                                <span class="car-year">Year: <?php echo htmlspecialchars($car['car_year']); ?></span>
                                <span class="car-date">Added: <?php echo date('M j, Y', strtotime($car['created_at'])); ?></span>
                            </div>
                            <div class="car-actions">
                                <button onclick="confirmDelete(<?php echo $car['id']; ?>, '<?php echo htmlspecialchars(addslashes($car['car_name'])); ?>')" class="btn-delete">Delete</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>No cars yet!</h2>
                <p>Start showcasing your amazing cars</p>
                <a href="add_car.php" class="btn btn-primary">Add Your First Car</a>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        function confirmDelete(carId, carName) {
            if (confirm(`Are you sure you want to delete "${carName}"? This action cannot be undone.`)) {
                window.location.href = `my_cars.php?delete=${carId}`;
            }
        }
    </script>
</body>
</html>