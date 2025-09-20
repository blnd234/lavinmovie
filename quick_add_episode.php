<?php
// Quick script to update Episode 1 with new format
include 'movie_data.php';

// Episode 1 data
$episodeNumber = 1;
$episodeTitle = "Hour 1: The Clock Ticks";
$episodeLink = "https://drive.google.com/file/d/1Qk8CQ1ndb4F1jOrsmO5g-RbgHMhg-5DR/view?usp=drive_link";

// Update the episode
if (updateEpisode($episodeNumber, $episodeTitle, $episodeLink)) {
    echo "✅ Episode 1 updated with new error handling!<br>";
    echo "Title: " . htmlspecialchars($episodeTitle) . "<br>";
    echo "Original Link: " . htmlspecialchars($episodeLink) . "<br>";
    echo "New Format: " . htmlspecialchars(getVideoEmbedLink($episodeLink)) . "<br><br>";

    echo "<div style='background: rgba(22, 153, 118, 0.1); border: 1px solid #169976; border-radius: 8px; padding: 1rem; margin: 1rem 0;'>";
    echo "<strong style='color: #169976;'>✨ New Features Added:</strong><br>";
    echo "• Automatic fallback for 403 errors<br>";
    echo "• Multiple Google Drive format attempts<br>";
    echo "• Direct download and open options if embedding fails<br>";
    echo "• Better error messages for users<br>";
    echo "</div>";

    echo '<a href="index.php" style="color: #169976; text-decoration: none; font-weight: bold; margin-right: 2rem;">🎬 Test Episode 1</a>';
    echo '<a href="admin.php" style="color: #169976; text-decoration: none; font-weight: bold;">⚙️ Admin Panel</a>';
} else {
    echo "❌ Failed to update Episode 1";
}
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #393E46;
    color: #ffffff;
    padding: 2rem;
    line-height: 1.6;
}
</style>