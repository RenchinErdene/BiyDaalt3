<?php
// muscle.php
require_once 'config.php';
$user = getCurrentUser();

// Fetch muscle cars from database
$conn = getDBConnection();
$sql = "SELECT c.*, u.username FROM cars c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.category = 'muscle'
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Muscle - Legendary Auto Mobiles</title>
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
    .justify-content-center {
        justify-content: center !important;
    }
    @media(min-width: 768px){
        header .nav{
            margin-right: 100px;
            margin-top: 25px;
        }
    }
    .slide{
        display:flex;
        align-items:center;
        justify-content:center;
        background:#000;
    }
    .slide img{
        max-width:100%;
        max-height:80vh;
        width:auto;
        height:auto;
        object-fit:contain;
    }
    @media (max-width:600px){
        .slide img{ max-height:60vh; }
    }
    .carousel-item img {
        height: 80vh;
        object-fit: contain;
        background: #000;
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
    .carousel-caption {
        background: rgba(0, 0, 0, 0.7);
        padding: 15px;
        border-radius: 10px;
    }
    .empty-state {
        text-align: center;
        padding: 100px 20px;
        color: white;
        background: rgba(0, 0, 0, 0.5);
        border-radius: 20px;
        margin: 50px auto;
        max-width: 600px;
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
            <a class="nav-link fw-bold py-1 px-0" href="tuners.php" style="color: whitesmoke; text-decoration: none;">Tuners</a>
            <a class="nav-link fw-bold py-1 px-0 active" href="muscle.php" style="color: whitesmoke; text-decoration: none;">Muscle</a>
            <a class="nav-link fw-bold py-1 px-0" href="mailto:B241940091@erdenetis.edu.mn" style="color: whitesmoke; text-decoration: none;">Contact</a>
            <?php if ($user): ?>
                <a class="nav-link fw-bold py-1 px-0" href="logout.php" style="color: whitesmoke; text-decoration: none;">Logout</a>
            <?php else: ?>
                <a class="nav-link fw-bold py-1 px-0" href="login.php" style="color: whitesmoke; text-decoration: none;">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    
    <?php if (count($cars) > 0): ?>
        <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php foreach ($cars as $index => $car): ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($car['image_path']); ?>" 
                             class="d-block w-100" 
                             alt="<?php echo htmlspecialchars($car['car_name']); ?>">
                        <div class="carousel-caption d-none d-md-block">
                            <h5><?php echo htmlspecialchars($car['car_name']); ?></h5>
                            <p><?php echo htmlspecialchars($car['car_brand']); ?> - <?php echo htmlspecialchars($car['car_year']); ?></p>
                            <small>Added by @<?php echo htmlspecialchars($car['username']); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    <?php else: ?>
        <div class="container">
            <div class="empty-state">
                <h2>No Muscle Cars Yet</h2>
                <p>Be the first to add your muscle car!</p>
                <?php if ($user): ?>
                    <a href="add_car.php" class="btn btn-light btn-lg mt-3">Add Your Car</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>