<?php
include 'movie_data.php';

// Handle form submissions
if ($_POST) {
    if (isset($_POST['update_episode'])) {
        $episodeNumber = (int)$_POST['episode_number'];
        $title = $_POST['episode_title'];
        $link = $_POST['episode_link'];
        $thumbnail = $_POST['episode_thumbnail'];

        if (updateEpisode($episodeNumber, $title, $link, $thumbnail)) {
            $success = "Episode $episodeNumber updated successfully!";
        } else {
            $error = "Failed to update episode $episodeNumber.";
        }
    }

    if (isset($_POST['update_poster'])) {
        $posterLink = $_POST['poster_link'];
        if (updateMoviePoster($posterLink)) {
            $success = "Movie poster updated successfully!";
        } else {
            $error = "Failed to update movie poster.";
        }
    }

    // Reload data after update
    if (file_exists('data.json')) {
        $savedData = json_decode(file_get_contents('data.json'), true);
        if ($savedData) {
            $movieData = array_merge($movieData, $savedData);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - MovieStream</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 2rem;
            background: #393E46;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .admin-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #169976;
        }

        .admin-header h1 {
            color: #169976;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #169976;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 2rem;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #ffffff;
        }

        .form-section {
            background: #2a2f35;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .form-section h2 {
            color: #169976;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #ffffff;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #393E46;
            border-radius: 8px;
            background: #393E46;
            color: #ffffff;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #169976;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 1rem;
            align-items: end;
        }

        .btn-submit {
            background: linear-gradient(135deg, #169976 0%, #12764d 100%);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(22, 153, 118, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(22, 153, 118, 0.4);
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(22, 153, 118, 0.2);
            border: 1px solid #169976;
            color: #169976;
        }

        .alert-error {
            background: rgba(255, 82, 82, 0.2);
            border: 1px solid #ff5252;
            color: #ff5252;
        }

        .episodes-list {
            max-height: 400px;
            overflow-y: auto;
            background: #393E46;
            border-radius: 8px;
            padding: 1rem;
        }

        .episode-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem;
            margin-bottom: 0.5rem;
            background: #2a2f35;
            border-radius: 6px;
            border-left: 4px solid transparent;
        }

        .episode-item.has-link {
            border-left-color: #169976;
        }

        .episode-item.no-link {
            border-left-color: #ff5252;
        }

        .episode-info h4 {
            color: #ffffff;
            margin-bottom: 0.2rem;
        }

        .episode-info p {
            color: #ccc;
            font-size: 0.9rem;
        }

        .episode-status {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-available {
            background: rgba(22, 153, 118, 0.2);
            color: #169976;
        }

        .status-missing {
            background: rgba(255, 82, 82, 0.2);
            color: #ff5252;
        }

        .instructions {
            background: #2a2f35;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #169976;
            margin-bottom: 2rem;
        }

        .instructions h3 {
            color: #169976;
            margin-bottom: 1rem;
        }

        .instructions ol {
            color: #ccc;
            line-height: 1.6;
        }

        .instructions li {
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .admin-container {
                margin: 1rem;
                padding: 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .episode-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Movie Site
        </a>

        <div class="admin-header">
            <h1><i class="fas fa-cog"></i> Admin Panel</h1>
            <p>Manage your movie episodes and content</p>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="instructions">
            <h3><i class="fas fa-info-circle"></i> How to Add Video Links</h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 1rem;">
                <div>
                    <h4 style="color: #169976; margin-bottom: 0.5rem;">🎥 Google Drive (Recommended)</h4>
                    <ol style="font-size: 0.9rem;">
                        <li>Upload video to Google Drive</li>
                        <li>Right-click → "Share"</li>
                        <li>Set to "Anyone with the link can view"</li>
                        <li>Copy the share link</li>
                        <li><strong>Important:</strong> Make sure the file is NOT in a restricted folder</li>
                    </ol>
                </div>

                <div>
                    <h4 style="color: #169976; margin-bottom: 0.5rem;">🌐 Other Platforms</h4>
                    <ul style="font-size: 0.9rem; list-style: none; padding: 0;">
                        <li>✅ YouTube links</li>
                        <li>✅ Vimeo links</li>
                        <li>✅ Dailymotion links</li>
                        <li>✅ Direct MP4 URLs</li>
                        <li>✅ Any embed links</li>
                    </ul>
                </div>
            </div>

            <div style="background: rgba(255, 152, 0, 0.1); border: 1px solid #ff9800; border-radius: 8px; padding: 1rem; margin-top: 1rem;">
                <strong style="color: #ff9800;">⚠️ Google Drive Issues:</strong>
                <ul style="margin-top: 0.5rem; font-size: 0.9rem;">
                    <li>Large files (>100MB) cannot be streamed directly</li>
                    <li>Files may show virus scan warnings</li>
                    <li>Users will see "Watch in Google Drive" or "Download" options</li>
                    <li><strong>Recommended:</strong> <a href="youtube_guide.php" style="color: #169976; text-decoration: none;">📺 Upload to YouTube (unlisted) instead</a></li>
                </ul>
            </div>
        </div>

        <!-- Movie Poster Update -->
        <div class="form-section">
            <h2><i class="fas fa-image"></i> Update Movie Poster</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="poster_link">Poster Image URL:</label>
                    <input type="url" id="poster_link" name="poster_link" value="<?php echo htmlspecialchars($movieData['poster']); ?>" required>
                </div>
                <button type="submit" name="update_poster" class="btn-submit">
                    <i class="fas fa-save"></i> Update Poster
                </button>
            </form>
        </div>

        <!-- Episode Update -->
        <div class="form-section">
            <h2><i class="fas fa-video"></i> Update Episode</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="episode_number">Episode Number:</label>
                        <select id="episode_number" name="episode_number" required>
                            <?php for ($i = 1; $i <= 24; $i++): ?>
                                <option value="<?php echo $i; ?>">Episode <?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="episode_title">Episode Title:</label>
                        <input type="text" id="episode_title" name="episode_title" placeholder="e.g., Hour 1: The Clock Ticks" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="episode_link">Video Link (Google Drive, YouTube, Vimeo, etc.):</label>
                    <input type="url" id="episode_link" name="episode_link" placeholder="https://drive.google.com/file/d/... or https://youtube.com/watch?v=..." required>
                    <small style="color: #ccc; font-size: 0.85rem; display: block; margin-top: 0.3rem;">
                        Supports: Google Drive, YouTube, Vimeo, Dailymotion, direct MP4 links
                    </small>
                </div>

                <div class="form-group">
                    <label for="episode_thumbnail">Episode Thumbnail URL (Optional):</label>
                    <input type="url" id="episode_thumbnail" name="episode_thumbnail" placeholder="https://example.com/thumbnail.jpg">
                </div>

                <button type="submit" name="update_episode" class="btn-submit">
                    <i class="fas fa-save"></i> Update Episode
                </button>
            </form>
        </div>

        <!-- Episodes Status -->
        <div class="form-section">
            <h2><i class="fas fa-list"></i> Episodes Status</h2>
            <div class="episodes-list">
                <?php foreach ($movieData['episodes'] as $index => $episode): ?>
                    <div class="episode-item <?php echo !empty($episode['link']) ? 'has-link' : 'no-link'; ?>">
                        <div class="episode-info">
                            <h4>Episode <?php echo $index + 1; ?></h4>
                            <p><?php echo htmlspecialchars($episode['title']); ?></p>
                        </div>
                        <div class="episode-status <?php echo !empty($episode['link']) ? 'status-available' : 'status-missing'; ?>">
                            <?php echo !empty($episode['link']) ? 'Available' : 'Missing'; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        // Auto-fill episode title when episode number changes
        document.getElementById('episode_number').addEventListener('change', function() {
            const episodeNumber = this.value;
            const titleField = document.getElementById('episode_title');

            // Get current episode data
            const episodes = <?php echo json_encode($movieData['episodes']); ?>;
            const currentEpisode = episodes[episodeNumber - 1];

            if (currentEpisode && currentEpisode.title) {
                titleField.value = currentEpisode.title;
            } else {
                titleField.value = `Hour ${episodeNumber}: The Clock Ticks`;
            }

            // Fill current link if exists
            const linkField = document.getElementById('episode_link');
            if (currentEpisode && currentEpisode.link) {
                linkField.value = currentEpisode.link;
            }

            // Fill current thumbnail if exists
            const thumbnailField = document.getElementById('episode_thumbnail');
            if (currentEpisode && currentEpisode.thumbnail) {
                thumbnailField.value = currentEpisode.thumbnail;
            }
        });

        // Trigger change event on page load
        document.getElementById('episode_number').dispatchEvent(new Event('change'));
    </script>
</body>
</html>