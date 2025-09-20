alert("بەخێربێی لاڤین")
// Global variables
let currentEpisode = 1;
let totalEpisodes = 24;
let episodeData = [];

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    loadEpisodeData();
    setupSmoothScrolling();
});

// Load episode data from PHP
function loadEpisodeData() {
    // This will be populated by PHP
    episodeData = window.movieEpisodes || [];
}

// Smooth scrolling for navigation links
function setupSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Start watching function
function startWatching() {
    const firstEpisodeWithLink = episodeData.find(ep => ep.link);
    if (firstEpisodeWithLink) {
        const episodeNumber = episodeData.indexOf(firstEpisodeWithLink) + 1;
        playEpisode(episodeNumber, firstEpisodeWithLink.link);
    } else {
        showNotification('No episodes available yet. Please contact admin to add episode links.', 'warning');
    }
}

// Play specific episode
function playEpisode(episodeNumber, videoLink) {
    if (!videoLink) {
        showNotification('This episode is not available yet.', 'warning');
        return;
    }

    currentEpisode = episodeNumber;

    // Check if it's a Google Drive link and provide fallback
    if (videoLink.includes('drive.google.com')) {
        // Extract file ID for alternative options
        const fileIdMatch = videoLink.match(/\/d\/([a-zA-Z0-9-_]+)|id=([a-zA-Z0-9-_]+)/);
        if (fileIdMatch) {
            const fileId = fileIdMatch[1] || fileIdMatch[2];
            setupGoogleDrivePlayer(episodeNumber, fileId, videoLink);
            return;
        }
    }

    // Update video player for other platforms
    document.getElementById('videoPlayer').src = videoLink;
    document.getElementById('currentEpisodeTitle').textContent = `Episode ${episodeNumber}`;

    // Update navigation buttons
    updateNavigationButtons();

    // Show modal
    document.getElementById('videoModal').style.display = 'block';
    document.body.style.overflow = 'hidden';

    // Add to watch history
    updateWatchHistory(episodeNumber);
}

// Setup Google Drive player with error handling
function setupGoogleDrivePlayer(episodeNumber, fileId, originalLink) {
    const videoContainer = document.querySelector('.video-player');

    // Show loading initially
    videoContainer.innerHTML = `
        <div id="loadingContainer" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 400px; background: #2a2f35; color: white;">
            <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: #169976; margin-bottom: 1rem;"></i>
            <p>Preparing video stream...</p>
            <small style="color: #ccc; margin-top: 0.5rem;">This may take a moment for large files</small>
        </div>
    `;

    // Set up modal first
    document.getElementById('currentEpisodeTitle').textContent = `Episode ${episodeNumber}`;
    updateNavigationButtons();
    document.getElementById('videoModal').style.display = 'block';
    document.body.style.overflow = 'hidden';

    // Try to get the actual streaming URL
    setTimeout(() => {
        tryGoogleDriveStream(fileId, episodeNumber);
    }, 1000);

    updateWatchHistory(episodeNumber);
}

// Try different Google Drive streaming methods
function tryGoogleDriveStream(fileId, episodeNumber) {
    const videoContainer = document.querySelector('.video-player');

    // For large files, Google Drive doesn't allow direct streaming
    // Show options immediately instead of trying to load
    videoContainer.innerHTML = `
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 400px; background: #2a2f35; color: white; text-align: center; padding: 2rem;">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-bottom: 2rem;">
                <button onclick="openGoogleDriveViewer('${fileId}')"
                   style="background: #169976; color: white; padding: 1rem 2rem; border: none; border-radius: 25px; cursor: pointer; font-weight: 500; font-size: 1rem;">
                    <i class="fas fa-play"></i> کلیک بکە بۆ سێر کردن
                </button>
            </div>

            <div style="background: rgba(22, 153, 118, 0.1); border-radius: 8px; padding: 1.5rem; max-width: 500px;">
               
            </div>
        </div>
    `;
}

// Show Google Drive error with alternatives
function showGoogleDriveError(fileId, episodeNumber) {
    const videoContainer = document.querySelector('.video-player');
    videoContainer.innerHTML = `
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 400px; background: #2a2f35; color: white; text-align: center; padding: 2rem;">
            <i class="fas fa-play-circle" style="font-size: 3rem; color: #ff9800; margin-bottom: 1rem;"></i>
            <h3 style="color: #ff9800; margin-bottom: 1rem;">Stream Options Available</h3>
            <p style="margin-bottom: 2rem; max-width: 500px; line-height: 1.6;">
                Google Drive streaming has restrictions for large files. Choose an option below to watch the episode.
            </p>

            <div style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-bottom: 2rem;">
                <button onclick="openGoogleDriveStream('${fileId}')"
                   style="background: #169976; color: white; padding: 0.8rem 1.5rem; border: none; border-radius: 25px; cursor: pointer; font-weight: 500;">
                    <i class="fas fa-play"></i> Stream in New Tab
                </button>

                <a href="https://drive.google.com/file/d/${fileId}/view" target="_blank"
                   style="background: #393E46; color: white; padding: 0.8rem 1.5rem; border-radius: 25px; text-decoration: none; font-weight: 500;">
                    <i class="fas fa-external-link-alt"></i> Open in Google Drive
                </a>
            </div>

            <div style="background: rgba(22, 153, 118, 0.1); border-radius: 8px; padding: 1rem; max-width: 500px;">
                <strong style="color: #169976;">💡 Recommended Solution:</strong>
                <p style="font-size: 0.9rem; margin-top: 0.5rem;">
                    For better streaming experience, upload episodes to YouTube as "Unlisted" videos.
                    This bypasses all Google Drive restrictions and provides reliable playback.
                </p>
            </div>
        </div>
    `;
}

// Open Google Drive viewer
function openGoogleDriveViewer(fileId) {
    const url = `https://drive.google.com/file/d/${fileId}/view`;
    window.open(url, '_blank', 'width=1200,height=800,scrollbars=yes,resizable=yes');

    showNotification('Opening Google Drive viewer. You can stream the video there.', 'info');
}

// Download and play option
function downloadAndPlay(fileId) {
    const downloadUrl = `https://drive.google.com/uc?export=download&id=${fileId}`;
    window.open(downloadUrl, '_blank');

    showNotification('Download started. You can play the video locally after download completes.', 'info');
}

// Close video modal
function closeVideo() {
    document.getElementById('videoModal').style.display = 'none';

    // Reset video player content
    const videoContainer = document.querySelector('.video-player');
    videoContainer.innerHTML = '<iframe id="videoPlayer" src="" frameborder="0" allowfullscreen></iframe>';

    document.body.style.overflow = 'auto';
}

// Navigate to previous episode
function previousEpisode() {
    if (currentEpisode > 1) {
        const prevEpisode = currentEpisode - 1;
        const episodeLink = getEpisodeLink(prevEpisode);
        if (episodeLink) {
            playEpisode(prevEpisode, episodeLink);
        } else {
            showNotification(`Episode ${prevEpisode} is not available yet.`, 'warning');
        }
    }
}

// Navigate to next episode
function nextEpisode() {
    if (currentEpisode < totalEpisodes) {
        const nextEpisode = currentEpisode + 1;
        const episodeLink = getEpisodeLink(nextEpisode);
        if (episodeLink) {
            playEpisode(nextEpisode, episodeLink);
        } else {
            showNotification(`Episode ${nextEpisode} is not available yet.`, 'warning');
        }
    }
}

// Get episode link by number
function getEpisodeLink(episodeNumber) {
    const episode = episodeData[episodeNumber - 1];
    return episode ? episode.link : null;
}

// Update navigation buttons state
function updateNavigationButtons() {
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    // Check if previous episode exists and has a link
    let hasPrevious = false;
    for (let i = currentEpisode - 2; i >= 0; i--) {
        if (episodeData[i] && episodeData[i].link) {
            hasPrevious = true;
            break;
        }
    }

    // Check if next episode exists and has a link
    let hasNext = false;
    for (let i = currentEpisode; i < totalEpisodes; i++) {
        if (episodeData[i] && episodeData[i].link) {
            hasNext = true;
            break;
        }
    }

    prevBtn.disabled = !hasPrevious;
    nextBtn.disabled = !hasNext;
}

// Show notification
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;

    // Add notification styles if not already added
    if (!document.querySelector('#notification-styles')) {
        const styles = document.createElement('style');
        styles.id = 'notification-styles';
        styles.textContent = `
            .notification {
                position: fixed;
                top: 100px;
                right: 20px;
                background: #393E46;
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
                z-index: 3000;
                display: flex;
                align-items: center;
                gap: 1rem;
                max-width: 400px;
                animation: slideIn 0.3s ease;
                border-left: 4px solid #169976;
            }

            .notification-warning {
                border-left-color: #ff9800;
            }

            .notification button {
                background: none;
                border: none;
                color: white;
                cursor: pointer;
                padding: 0.25rem;
                border-radius: 3px;
                transition: background-color 0.3s ease;
            }

            .notification button:hover {
                background-color: rgba(255, 255, 255, 0.1);
            }

            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(styles);
    }

    // Add to page
    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Update watch history (for future enhancements)
function updateWatchHistory(episodeNumber) {
    let watchHistory = JSON.parse(localStorage.getItem('watchHistory') || '[]');

    // Remove episode if already in history
    watchHistory = watchHistory.filter(ep => ep.episode !== episodeNumber);

    // Add to beginning of history
    watchHistory.unshift({
        episode: episodeNumber,
        timestamp: Date.now(),
        date: new Date().toLocaleDateString()
    });

    // Keep only last 10 episodes
    watchHistory = watchHistory.slice(0, 10);

    localStorage.setItem('watchHistory', JSON.stringify(watchHistory));
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('videoModal');
    if (modal.style.display === 'block') {
        switch(e.key) {
            case 'Escape':
                closeVideo();
                break;
            case 'ArrowLeft':
                if (!document.getElementById('prevBtn').disabled) {
                    previousEpisode();
                }
                break;
            case 'ArrowRight':
                if (!document.getElementById('nextBtn').disabled) {
                    nextEpisode();
                }
                break;
        }
    }
});

// Close modal when clicking outside
document.getElementById('videoModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeVideo();
    }
});

// Intersection Observer for scroll animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe episode cards for animations
document.addEventListener('DOMContentLoaded', function() {
    const episodeCards = document.querySelectorAll('.episode-card');
    episodeCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
        observer.observe(card);
    });
});

// Loading state for video player
document.getElementById('videoPlayer').addEventListener('load', function() {
    // Video loaded successfully
});

document.getElementById('videoPlayer').addEventListener('error', function() {
    showNotification('Error loading video. Please check the video link.', 'warning');
});