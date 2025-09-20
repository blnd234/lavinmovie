<?php
// Movie data structure
$movieData = [
    'title' => '24',
    'description' => 'Jack Bauer races against the clock to stop terrorists and save the day in this action-packed thriller series. Each season covers 24 hours in real-time.',
    'year' => '2001-2010',
    'rating' => '8.4/10',
    'duration' => '24 Episodes',
    'poster' => 'https://via.placeholder.com/300x450/393E46/169976?text=24+SERIES',
    'episodes' => []
];

// Initialize 24 episodes with default data
for ($i = 1; $i <= 24; $i++) {
    $movieData['episodes'][] = [
        'title' => "Hour $i: The Clock Ticks",
        'link' => '',
        'thumbnail' => '',
        'duration' => '42 min'
    ];
}

// Load saved data if exists
if (file_exists('data.json')) {
    $savedData = json_decode(file_get_contents('data.json'), true);
    if ($savedData) {
        $movieData = array_merge($movieData, $savedData);
    }
}

// Function to save movie data
function saveMovieData($data) {
    return file_put_contents('data.json', json_encode($data, JSON_PRETTY_PRINT));
}

// Function to get video embed link from various platforms
function getVideoEmbedLink($shareLink) {
    if (empty($shareLink)) {
        return '';
    }

    // Google Drive handling
    if (strpos($shareLink, 'drive.google.com') !== false) {
        $patterns = [
            '/\/file\/d\/([a-zA-Z0-9-_]+)/',
            '/id=([a-zA-Z0-9-_]+)/',
            '/\/d\/([a-zA-Z0-9-_]+)/'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $shareLink, $matches)) {
                $fileId = $matches[1];
                // Use direct streaming format that bypasses virus scan
                return "https://drive.google.com/uc?export=download&id={$fileId}&confirm=t";
            }
        }
    }

    // YouTube handling
    if (strpos($shareLink, 'youtube.com') !== false || strpos($shareLink, 'youtu.be') !== false) {
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $shareLink, $matches)) {
            return "https://www.youtube.com/embed/{$matches[1]}";
        }
    }

    // Vimeo handling
    if (strpos($shareLink, 'vimeo.com') !== false) {
        if (preg_match('/vimeo\.com\/(\d+)/', $shareLink, $matches)) {
            return "https://player.vimeo.com/video/{$matches[1]}";
        }
    }

    // Dailymotion handling
    if (strpos($shareLink, 'dailymotion.com') !== false) {
        if (preg_match('/dailymotion\.com\/video\/([a-zA-Z0-9_-]+)/', $shareLink, $matches)) {
            return "https://www.dailymotion.com/embed/video/{$matches[1]}";
        }
    }

    // If it's already an embed link or direct video link, return as is
    if (strpos($shareLink, '/embed/') !== false ||
        strpos($shareLink, '/preview') !== false ||
        preg_match('/\.(mp4|webm|ogg|avi|mov)$/i', $shareLink)) {
        return $shareLink;
    }

    return $shareLink;
}

// Function to update episode data
function updateEpisode($episodeNumber, $title, $link, $thumbnail = '') {
    global $movieData;

    if ($episodeNumber >= 1 && $episodeNumber <= 24) {
        $movieData['episodes'][$episodeNumber - 1] = [
            'title' => $title,
            'link' => getVideoEmbedLink($link),
            'thumbnail' => $thumbnail,
            'duration' => '42 min'
        ];
        return saveMovieData($movieData);
    }
    return false;
}

// Function to update movie poster
function updateMoviePoster($posterLink) {
    global $movieData;
    $movieData['poster'] = $posterLink;
    return saveMovieData($movieData);
}
?>