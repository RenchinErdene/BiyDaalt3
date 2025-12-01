<?php
// index.php - Main homepage
require_once 'config.php';
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Legendary Auto Mobiles</title>
<link rel="icon" type="image/jpg" href="favicon.jpg">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    .cover-container{
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 3rem;
        background: rgba(0,0,0,0.5); 
        box-sizing: border-box;
    }
    header.masthead{
        width: 100%;
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 2rem;
        position: absolute;
        top: 0;
        left: 0;
    }
    main.centered{
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        min-height: 100vh; 
        box-sizing: border-box;
    }
    .masthead-brand{
        margin: 0 auto;
        font-size: 1.25rem;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
    }
    h3{
        margin-top: 25px;
        margin-left: 200px;
    }
    header img{
        height: 200px;
        width: 200px;
        margin-top: 10px;
        margin-left: 20px;
    }
    .nav-masthead{
        display: flex;
        gap: 1rem;
        margin-left: auto;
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
    nav{
        display: block;
        unicode-bidi: isolate;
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
    
    .btn-album {
        margin-top: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255,255,255,0.2);
    }
    
    .btn-album:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(255,255,255,0.3);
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
            <a class="nav-link fw-bold py-1 px-0 active" aria-current="page" href="index.php" style="color: whitesmoke; text-decoration: none;">Home</a>
            <a class="nav-link fw-bold py-1 px-0" href="tuners.php" style="color: whitesmoke; text-decoration: none;">Tuners</a>
            <a class="nav-link fw-bold py-1 px-0" href="muscle.php" style="color: whitesmoke; text-decoration: none;">Muscle</a>
            <a class="nav-link fw-bold py-1 px-0" href="mailto:B241940091@erdenetis.edu.mn" style="color: whitesmoke; text-decoration: none;">Contact</a>
            <?php if ($user): ?>
                <a class="nav-link fw-bold py-1 px-0" href="logout.php" style="color: whitesmoke; text-decoration: none;">Logout</a>
            <?php else: ?>
                <a class="nav-link fw-bold py-1 px-0" href="login.php" style="color: whitesmoke; text-decoration: none;">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="centered">
        <h1 style="font-size: 4rem; text-shadow: 0 4px 8px rgba(0,0,0,0.8);">A premium experience.</h1>
        <p class="lead" style="font-size: 1.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.8);">The fastest and most luxurious automobiles.</p>
        <a class="btn btn-lg btn-light fw-bold border-white bg-white btn-album" href="album.php">Our Car Album</a>
    </main>
</body>
</html>