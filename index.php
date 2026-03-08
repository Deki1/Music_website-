<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SoundWaves | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
<header>
    <div class="logo"> 
        <img class="logo" src="images/logo.jpeg" alt="SoundWaves logo">SoundWaves
    </div>
    <nav>
            <ul class="nav">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="music.php">Music</a></li>
                <li class="nav-item"><a class="nav-link" href="tour.php">Tour</a></li>
                <li class="nav-item"><a class="nav-link" href="videos.php">Videos</a></li>
                <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
            </ul>
    </nav>
</header>
<main>
    <section class="hero">
        <h1 class="tagline">SoundWaves-Feel the Music, Live the Moment </h1>
        <p>SoundWaves is a modern music brand bringing live energy, studio creativity, and community together in one place.Your official hub for music, tours, and exclusive content.</p>

<!-- BOOTSTRAP CAROUSEL -->
        <div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">

            <!-- Indicators -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>

            <!-- Slides -->
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="images/livecon.jpg" class="d-block w-100" alt="Live concert">
                </div>

                <div class="carousel-item">
                    <img src="images/studio.jpg" class="d-block w-100" alt="Studio session">
                </div>

                <div class="carousel-item">
                    <img src="images/musicpro.jpg" class="d-block w-100" alt="Music production">
                </div>
            </div>

            <!-- Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>
    </section>
</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> SoundWaves. All rights reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>