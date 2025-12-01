<?php
// tuners.php
require_once 'config.php';
$user = getCurrentUser();

// Fetch tuner cars from database
$conn = getDBConnection();
$sql = "SELECT c.*, u.username FROM cars c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.category = 'tuner'
        ORDER BY c.created_at DESC";
$result = $conn->query($sql);
$cars = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Tuners - Legendary Auto Mobiles</title>
<link rel="icon" type="image/jpg" href="favicon.jpg" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { 
        font-family: 'Trebuchet MS', Arial, sans-serif; 
        background: #111; 
        color: #eee; 
        line-height: 1.6; 
        background-image: url("background1.jpg"); 
        background-size: cover;
        background-attachment: fixed;
    }
    
    .card-img-top{
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .card:hover .card-img-top {
        transform: scale(1.05);
    }
    .card{
        display: flex;
        flex-direction: column;
        height: 100%;
        background: rgba(17, 17, 17, 0.9);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(255, 255, 255, 0.2);
    }
    .card-body{
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
    }
    .justify-content-center {
        justify-content: center !important;
    }
    @media(min-width: 768px){
        header .nav{
            margin-right: 100px;
            margin-top: 25px;
        }
    }
    header img{
        height: 200px;
        width: 200px;
        margin-top: 10px;
        margin-left: 20px;
    }
    .nav-link{
        position: relative;
        padding: .25rem .75rem;
        padding-bottom: .45rem;
        color: rgba(255,255,255,.9);
        text-decoration: none;
        display: inline-block;
    }
    .nav-link::after{
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 6px;
        height: 3px;
        background: white;
        transform: scaleX(0);
        transform-origin: left center;
        transition: transform .25s cubic-bezier(.2,.8,.2,1);
    }
    .nav-link:hover::after,
    .nav-link.active::after{
        transform: scaleX(1);
    }
    .nav{
        display: flex;
        gap: 1rem;           
        align-items: center;
        padding-left: 0;
        margin-bottom: 0;
        list-style: none;
    }
    .nav-masthead .nav-link.active{
        color: white;
        border-bottom-color: white;
    }
    .fw-bold{
        font-weight: 700 !important;
    }
    header.mb-auto {
        display: flex;
        align-items: center;       
        justify-content: space-between;
        padding: 1rem 2rem;
    }
    header.mb-auto h2 {
        margin: 0;
        margin-left: 1rem;
        font-size: 1.75rem;
        color: #fff;
        flex: 1;                  
    }
    .user-info {
        color: rgba(255,255,255,.9);
        margin-right: 1rem;
        font-size: 0.95rem;
    }
    .car-meta {
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.9rem;
        color: #aaa;
    }
    .empty-state {
        text-align: center;
        padding: 100px 20px;
        color: white;
    }
    .empty-state h2 {
        font-size: 2.5rem;
        margin-bottom: 20px;
    }
</style>
</head>
<body>
    <header class="mb-auto">
        <img src="logo.jpg" alt="Legendary Autos Logo" class="float-md-start mb-3">
        <h2><strong>Everything</strong> from 2NZ to V12</h2>
        <nav class="nav nav-masthead justify-content-center float-md-end">
            <?php if ($user): ?>
                <span class="user-info">👤 <?php echo htmlspecialchars($user['username']); ?></span>
                <a class="nav-link fw-bold py-1 px-0" href="add_car.php" style="color: whitesmoke; text-decoration: none;">Add Car</a>
                <a class="nav-link fw-bold py-1 px-0" href="my_cars.php" style="color: whitesmoke; text-decoration: none;">My Cars</a>
            <?php endif; ?>
            <a class="nav-link fw-bold py-1 px-0" href="index.php" style="color: whitesmoke; text-decoration: none;">Home</a>
            <a class="nav-link fw-bold py-1 px-0 active" href="tuners.php" style="color: whitesmoke; text-decoration: none;">Tuners</a>
            <a class="nav-link fw-bold py-1 px-0" href="muscle.php" style="color: whitesmoke; text-decoration: none;">Muscle</a>
            <a class="nav-link fw-bold py-1 px-0" href="mailto:B241940091@erdenetis.edu.mn" style="color: whitesmoke; text-decoration: none;">Contact</a>
            <?php if ($user): ?>
                <a class="nav-link fw-bold py-1 px-0" href="logout.php" style="color: whitesmoke; text-decoration: none;">Logout</a>
            <?php else: ?>
                <a class="nav-link fw-bold py-1 px-0" href="login.php" style="color: whitesmoke; text-decoration: none;">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <div class="album py-5 bg-dark bg-opacity-50">
            <div class="container">
                <h1 class="text-center mb-4" style="font-size: 3rem; text-shadow: 0 4px 8px rgba(0,0,0,0.8);">Tuner Cars</h1>
                <?php if (count($cars) > 0): ?>
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                        <?php foreach ($cars as $car): ?>
                            <div class="col">
                                <div class="card shadow-sm">
                                    <img src="<?php echo htmlspecialchars($car['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($car['car_name']); ?>" 
                                         class="card-img-top">
                                    <div class="card-body">
                                        <h5 class="card-title" style="color: #fff;"><?php echo htmlspecialchars($car['car_name']); ?></h5>
                                        <h6 style="color: #aaa;"><?php echo htmlspecialchars($car['car_brand']); ?> - <?php echo htmlspecialchars($car['car_year']); ?></h6>
                                        <p class="card-text" style="color: white;">
                                            <?php echo htmlspecialchars($car['description']); ?>
                                        </p>
                                        <div class="car-meta">
                                            <small>Added by @<?php echo htmlspecialchars($car['username']); ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h2>No Tuner Cars Yet</h2>
                        <p>Be the first to add your tuner car!</p>
                        <?php if ($user): ?>
                            <a href="add_car.php" class="btn btn-light btn-lg mt-3">Add Your Car</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>