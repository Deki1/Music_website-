<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SoundWaves | Videos</title>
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

<main class="container mt-5">

<h1>Music Videos</h1>

<p>
Watch our latest performances, studio sessions, and official music videos.
</p>

<div class="row">

<div class="col-md-6 mb-4">
<iframe width="100%" height="315"
src="https://www.youtube.com/embed/tgbNymZ7vqY"
title="Music Video"
frameborder="0"
allowfullscreen>
</iframe>
</div>

<div class="col-md-6 mb-4">
<iframe width="100%" height="315"
src="https://www.youtube.com/embed/tgbNymZ7vqY"
title="Music Video"
frameborder="0"
allowfullscreen>
</iframe>
</div>

</div>

</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> SoundWaves. All rights reserved.</p>
</footer>

</body>
</html>