<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouTube Upload Guide - MovieStream</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <a href="admin.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Admin Panel
        </a>

        <div class="admin-header">
            <h1><i class="fab fa-youtube"></i> YouTube Upload Guide</h1>
            <p>The best solution for reliable video streaming</p>
        </div>

        <div class="form-section">
            <h2><i class="fas fa-upload"></i> Step-by-Step YouTube Setup</h2>

            <div style="display: grid; gap: 2rem;">
                <div class="instruction-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Create YouTube Channel</h3>
                        <p>Go to <a href="https://youtube.com" target="_blank" style="color: #169976;">YouTube.com</a> and create an account if you don't have one.</p>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Upload Your Episode</h3>
                        <p>Click the <strong>+ Create</strong> button → <strong>Upload video</strong></p>
                        <p>Select your episode file (Modern Family S01E01 Pilot.mkv)</p>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Set to Unlisted</h3>
                        <p><strong>Very Important:</strong> Set visibility to <strong>"Unlisted"</strong></p>
                        <ul style="margin-top: 0.5rem; color: #ccc;">
                            <li>✅ Unlisted = Only people with link can view</li>
                            <li>❌ Don't use "Private" (won't work for embedding)</li>
                            <li>❌ Don't use "Public" (everyone can see it)</li>
                        </ul>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3>Add Title and Description</h3>
                        <p><strong>Title:</strong> Modern Family S01E01 - Pilot</p>
                        <p><strong>Description:</strong> Episode 1 of Modern Family Season 1</p>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h3>Publish and Copy Link</h3>
                        <p>After upload completes, click <strong>Publish</strong></p>
                        <p>Copy the YouTube URL (e.g., https://youtube.com/watch?v=ABC123)</p>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">6</div>
                    <div class="step-content">
                        <h3>Add to Your Website</h3>
                        <p>Go to <a href="admin.php" style="color: #169976;">Admin Panel</a> and paste the YouTube link</p>
                        <p>The system will automatically convert it to embed format!</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2><i class="fas fa-check-circle"></i> Why YouTube is Better</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <div class="benefit-card">
                    <i class="fas fa-play-circle" style="color: #169976; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <h4>Instant Streaming</h4>
                    <p>No loading issues or file size limits</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-mobile-alt" style="color: #169976; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <h4>Mobile Friendly</h4>
                    <p>Works perfectly on all devices</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-shield-alt" style="color: #169976; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <h4>No Restrictions</h4>
                    <p>No virus warnings or permission issues</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-tachometer-alt" style="color: #169976; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <h4>Fast Loading</h4>
                    <p>YouTube's global CDN ensures quick playback</p>
                </div>
            </div>
        </div>

        <div class="alert alert-success">
            <i class="fas fa-lightbulb"></i>
            <strong>Pro Tip:</strong> You can upload all 24 episodes to one YouTube channel and create a playlist for easy management!
        </div>
    </div>

    <style>
        .instruction-step {
            display: flex;
            gap: 1.5rem;
            align-items: flex-start;
            padding: 1.5rem;
            background: #2a2f35;
            border-radius: 10px;
            border-left: 4px solid #169976;
        }

        .step-number {
            background: #169976;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .step-content h3 {
            color: #169976;
            margin-bottom: 0.5rem;
        }

        .step-content ul {
            padding-left: 1rem;
        }

        .benefit-card {
            background: #2a2f35;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
        }

        .benefit-card h4 {
            color: #ffffff;
            margin: 0.5rem 0;
        }

        .benefit-card p {
            color: #ccc;
            font-size: 0.9rem;
        }
    </style>
</body>
</html>