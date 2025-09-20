<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Stream - 24 Series</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'movie_data.php'; ?>

    <header class="header">
        <div class="container">
            <h1 class="logo"><i class="fas fa-play-circle"></i> bliind</h1>
            <nav class="nav">
                <a href="#home">Home</a>
                <a href="#episodes">Episodes</a>
                <a href="admin.php" class="admin-link"><i class="fas fa-cog"></i> Admin</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <section class="hero" id="home">
            <div class="container">
                <div class="hero-content">
                    <div class="movie-poster">
                        <img src="<?php echo $movieData['poster']; ?>" alt="24 Series Poster" id="moviePoster">
                    </div>
                    <div class="movie-info">
                        <h2 class="movie-title"><?php echo $movieData['title']; ?></h2>
                        <p class="movie-description"><?php echo $movieData['description']; ?></p>
                        <div class="movie-meta">
                            <span><i class="fas fa-calendar"></i> <?php echo $movieData['year']; ?></span>
                            <span><i class="fas fa-star"></i> <?php echo $movieData['rating']; ?></span>
                            <span><i class="fas fa-clock"></i> <?php echo $movieData['duration']; ?></span>
                        </div>
                        <button class="btn-primary" onclick="startWatching()">
                            <i class="fas fa-play"></i> سەیرکردن
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="episodes-section" id="episodes">
            <div class="container">
                <h3 class="section-title">ئەڵقەکان</h3>
                <div class="episodes-grid">
                    <?php foreach($movieData['episodes'] as $index => $episode): ?>
                    <div class="episode-card" onclick="playEpisode(<?php echo $index + 1; ?>, '<?php echo $episode['link']; ?>')">
                        <div class="episode-thumbnail">
                            <div class="play-overlay">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div class="episode-info">
                            <h4>ئەڵقەکان <?php echo $index + 1; ?></h4>
                            <p><?php echo $episode['title']; ?></p>
                            <span class="episode-duration"><?php echo $episode['duration']; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <!-- Video Player Modal -->
    <div class="video-modal" id="videoModal">
        <div class="video-container">
            <div class="video-header">
                <h4 id="currentEpisodeTitle">ئەڵقەکان 1</h4>
                <button class="close-btn" onclick="closeVideo()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="video-player">
                <iframe id="videoPlayer" src="" frameborder="0" allowfullscreen></iframe>
            </div>
            <div class="video-controls">
                <button onclick="previousEpisode()" id="prevBtn" disabled>
                    <i class="fas fa-backward"></i> پێشووتر
                </button>
                <button onclick="nextEpisode()" id="nextBtn">
                    داواتر <i class="fas fa-forward"></i>
                </button>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 MovieStream. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Pass episode data to JavaScript
        window.movieEpisodes = <?php echo json_encode($movieData['episodes']); ?>;
    </script>
    <script src="script.js"></script>
</body>
</html>