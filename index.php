<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>AI Palm Reader - Futuristic Palmistry</title>
    <meta name="description" content="Discover your future with our advanced AI Palm Reading technology. Get instant life, heart, and career analysis.">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="bg-gradient"></div>
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="app-container">
        <header id="app-header">
            <h1>PALM AI</h1>
            <p class="subtitle">Neural Network Destiny Analysis</p>
        </header>

        <main id="main-content">
            <div class="glass-panel text-center" id="home-panel">
                <div class="upload-zone" id="drop-zone">
                    <span class="upload-icon">✋</span>
                    <h3>Upload Your Palm</h3>
                    <p class="subtitle">or Drag and Drop Image</p>
                    <input type="file" id="palm-input" accept="image/*" class="hidden">
                </div>

                <div class="mt-20">
                    <button class="btn-neon" id="camera-btn">CAPTURE LIVE</button>
                </div>
                
                <p class="subtitle mt-20" style="font-size: 0.7rem;">
                    * Your image is processed securely and not stored permanently.
                </p>
            </div>

            <!-- Scanning UI (Hidden by default) -->
            <div id="scanning-panel" class="hidden">
                <div id="scanner-container">
                    <video id="video-preview" autoplay playsinline muted></video>
                    <canvas id="canvas-overlay"></canvas>
                    <div class="scan-line" id="scan-line"></div>
                    <div class="palm-guide"></div>
                </div>
                <div class="glass-panel mt-20">
                    <div id="scan-status">Detecting hand...</div>
                    <div style="width: 100%; height: 4px; background: var(--glass-border); border-radius: 2px; margin-top: 10px; overflow: hidden;">
                        <div id="scan-progress" style="width: 0%; height: 100%; background: var(--primary); transition: width 0.3s;"></div>
                    </div>
                </div>
                <div class="text-center mt-20">
                    <button class="btn-neon" id="capture-btn">SCAN NOW</button>
                    <button class="btn-neon" id="back-btn" style="background: var(--glass-bg); margin-left: 10px;">CANCEL</button>
                </div>
            </div>

            <!-- Results UI (Hidden by default) -->
            <div id="results-panel" class="hidden">
                <div class="glass-panel text-center">
                    <h2 id="user-name">Your Palm Reading</h2>
                    <div class="score-container">
                        <div class="score-item">
                            <div class="score-circle" id="energy-score">0%</div>
                            <span class="score-label">Energy</span>
                        </div>
                        <div class="score-item">
                            <div class="score-circle" id="wealth-score">0%</div>
                            <span class="score-label">Wealth</span>
                        </div>
                        <div class="score-item">
                            <div class="score-circle" id="love-score">0%</div>
                            <span class="score-label">Love</span>
                        </div>
                    </div>
                </div>

                <div class="swipe-container mt-20" id="prediction-cards">
                    <!-- Cards will be injected here -->
                </div>

                <div class="text-center mt-20">
                    <button class="btn-neon" id="download-btn">DOWNLOAD RESULT</button>
                    <button class="btn-neon mt-20" id="restart-btn" style="background: var(--glass-bg); width: 100%;">NEW SCAN</button>
                </div>
            </div>
        </main>

        <div id="loading-overlay" class="loading-overlay hidden">
            <div class="loader"></div>
            <p class="mt-20" id="loading-text">Analyzing neural patterns...</p>
        </div>
    </div>

    <script src="app.js"></script>
</body>
</html>
