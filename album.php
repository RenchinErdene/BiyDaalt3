<?php
// album.php
require_once 'config.php';

// Fetch all cars for the carousel
$conn = getDBConnection();
$sql = "SELECT c.*, u.username FROM cars c 
        JOIN users u ON c.user_id = u.id 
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
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Car Album - Legendary Autos</title>
  <link rel="icon" type="image/jpg" href="favicon.jpg">
  <style>
    :root{--bg:#0f1113;--accent:#fff;--muted:rgba(255,255,255,.45)}
    html,body{height:100%;margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial}
    body{display:flex;align-items:center;justify-content:center;background:var(--bg);color:var(--accent);padding:20px;
        background-image: url('background1.jpg');
        background-size: cover;
        background-attachment: fixed;
    }
    .carousel {
      width: min(1100px, 96vw);
      max-height: 80vh;
      aspect-ratio: 16/9;
      position:relative;
      overflow:hidden;
      border-radius:10px;
      background: rgba(0, 0, 0, 0.8);
      box-shadow: 0 8px 30px rgba(0,0,0,.6);
    }

    .carousel .slide {
      position:absolute;
      inset:0;
      display:flex;
      align-items:center;
      justify-content:center;
      opacity:0;
      transition:opacity .45s ease;
      will-change:opacity;
      pointer-events:none;
    }
    .carousel .slide.active{
      opacity:1;
      pointer-events:auto;
    }
    .carousel img{
      max-width:100%;
      max-height:100%;
      width:auto;
      height:auto;
      object-fit:contain;
      user-select:none;
      -webkit-user-drag:none;
    }

    .ctrl {
      position:absolute;
      top:50%;
      transform:translateY(-50%);
      width:44px;
      height:44px;
      border-radius:6px;
      background:rgba(0,0,0,.45);
      color:var(--accent);
      border:1px solid rgba(255,255,255,.06);
      display:grid;
      place-items:center;
      cursor:pointer;
      backdrop-filter: blur(4px);
      transition:background .12s ease;
      z-index: 10;
    }
    .ctrl:hover{background:rgba(255,255,255,.06)}
    .ctrl.left{left:12px}
    .ctrl.right{right:12px}
    .ctrl svg{width:18px;height:18px}

    .dots {
      position:absolute;
      left:50%;
      transform:translateX(-50%);
      bottom:12px;
      display:flex;
      gap:8px;
      z-index:5;
    }
    .dot {
      width:10px;height:10px;border-radius:50%;
      background:var(--muted);
      cursor:pointer;
      transition:transform .14s ease, background .14s ease, opacity .14s ease;
      opacity:.9;
    }
    .dot.active{background:var(--accent);transform:scale(1.25);opacity:1}

    .car-info {
        position: absolute;
        bottom: 50px;
        left: 20px;
        right: 20px;
        background: rgba(0, 0, 0, 0.7);
        padding: 15px 20px;
        border-radius: 10px;
        backdrop-filter: blur(10px);
        z-index: 5;
        text-align: left;
    }
    .car-info h3 {
        margin: 0 0 5px 0;
        font-size: 1.5rem;
    }
    .car-info p {
        margin: 0;
        color: #ccc;
        font-size: 0.9rem;
    }
    
    .back-link {
        position: absolute;
        top: 20px;
        left: 20px;
        color: white;
        text-decoration: none;
        background: rgba(0, 0, 0, 0.6);
        padding: 10px 20px;
        border-radius: 8px;
        backdrop-filter: blur(10px);
        z-index: 100;
        transition: all 0.3s ease;
    }
    .back-link:hover {
        background: rgba(255, 255, 255, 0.1);
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: white;
    }
    .empty-state h2 {
        font-size: 2rem;
        margin-bottom: 15px;
    }

    @media (max-width:600px){
      .ctrl{width:40px;height:40px}
      .carousel{aspect-ratio: 4/3}
      .car-info h3 {
          font-size: 1.2rem;
      }
      .car-info p {
          font-size: 0.8rem;
      }
    }
  </style>
</head>
<body>

  <a href="index.php" class="back-link">← Back to Home</a>

  <?php if (count($cars) > 0): ?>
  <div class="carousel" id="carousel">
    <?php foreach ($cars as $index => $car): ?>
      <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>">
        <img src="<?php echo htmlspecialchars($car['image_path']); ?>" 
             alt="<?php echo htmlspecialchars($car['car_name']); ?>">
        <div class="car-info">
          <h3><?php echo htmlspecialchars($car['car_name']); ?></h3>
          <p><?php echo htmlspecialchars($car['car_brand']); ?> - <?php echo htmlspecialchars($car['car_year']); ?> | 
             Category: <?php echo ucfirst(htmlspecialchars($car['category'])); ?> | 
             Added by @<?php echo htmlspecialchars($car['username']); ?></p>
        </div>
      </div>
    <?php endforeach; ?>

    <button class="ctrl left" id="prev" aria-label="Previous">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button class="ctrl right" id="next" aria-label="Next">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg>
    </button>

    <div class="dots" id="dots" aria-hidden="false"></div>
  </div>

  <script>
    (function(){
      const carousel = document.getElementById('carousel');
      const slides = Array.from(carousel.querySelectorAll('.slide'));
      const prevBtn = document.getElementById('prev');
      const nextBtn = document.getElementById('next');
      const dotsWrap = document.getElementById('dots');
      let index = 0;
      let autoplayInterval = 4000;
      let timer = null;

      // build dots
      slides.forEach((s,i)=>{
        const d = document.createElement('button');
        d.className = 'dot' + (i===0?' active':'');
        d.setAttribute('aria-label','Go to slide '+(i+1));
        d.addEventListener('click', ()=> go(i));
        dotsWrap.appendChild(d);
      });
      const dots = Array.from(dotsWrap.children);

      function show(i){
        slides.forEach((s,idx)=> s.classList.toggle('active', idx===i));
        dots.forEach((d,idx)=> d.classList.toggle('active', idx===i));
        index = i;
      }

      function go(i){
        if(i < 0) i = slides.length - 1;
        if(i >= slides.length) i = 0;
        show(i);
        resetTimer();
      }

      prevBtn.addEventListener('click', ()=> go(index-1));
      nextBtn.addEventListener('click', ()=> go(index+1));

      document.addEventListener('keydown',(e)=>{
        if(e.key === 'ArrowLeft') go(index-1);
        if(e.key === 'ArrowRight') go(index+1);
      });

      function startTimer(){
        if(timer) clearInterval(timer);
        timer = setInterval(()=> go(index+1), autoplayInterval);
      }
      function resetTimer(){
        clearInterval(timer);
        startTimer();
      }
      carousel.addEventListener('mouseenter', ()=> clearInterval(timer));
      carousel.addEventListener('mouseleave', ()=> startTimer());
      carousel.addEventListener('focusin', ()=> clearInterval(timer));
      carousel.addEventListener('focusout', ()=> startTimer());

      let touchStartX = 0;
      carousel.addEventListener('touchstart', e => touchStartX = e.changedTouches[0].clientX);
      carousel.addEventListener('touchend', e => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        if(Math.abs(dx) > 40) go(dx > 0 ? index-1 : index+1);
      });

      startTimer();
    })();
  </script>
  <?php else: ?>
    <div class="empty-state">
      <h2>No cars in the album yet!</h2>
      <p>Cars added by users will appear here.</p>
    </div>
  <?php endif; ?>

</body>
</html>