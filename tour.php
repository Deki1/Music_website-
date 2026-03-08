!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SoundWaves | Tour</title>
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

<h1>Upcoming Tours</h1>

<p>
Join SoundWaves live and experience the energy of our music on stage.
Check out our upcoming tour dates below.
</p>

<table class="table table-striped">

<tr>
<th>City</th>
<th>Date</th>
<th>Venue</th>
</tr>

<tr>
<td>Brisbane</td>
<td>10 July 2026</td>
<td>Riverstage</td>
</tr>

<tr>
<td>Sydney</td>
<td>18 July 2026</td>
<td>Sydney Opera House</td>
</tr>

<tr>
<td>Melbourne</td>
<td>25 July 2026</td>
<td>Rod Laver Arena</td>
</tr>

</table>

</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> SoundWaves. All rights reserved.</p>
</footer>

</body>
</html>