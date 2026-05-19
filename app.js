document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const dropZone = document.getElementById('drop-zone');
    const palmInput = document.getElementById('palm-input');
    const cameraBtn = document.getElementById('camera-btn');
    const captureBtn = document.getElementById('capture-btn');
    const backBtn = document.getElementById('back-btn');
    const homePanel = document.getElementById('home-panel');
    const scanningPanel = document.getElementById('scanning-panel');
    const resultsPanel = document.getElementById('results-panel');
    const video = document.getElementById('video-preview');
    const canvas = document.getElementById('canvas-overlay');
    const loadingOverlay = document.getElementById('loading-overlay');
    const predictionCards = document.getElementById('prediction-cards');
    const scanProgress = document.getElementById('scan-progress');
    const scanStatus = document.getElementById('scan-status');

    let stream = null;

    // --- Upload Logic ---
    dropZone.addEventListener('click', () => palmInput.click());

    palmInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFileUpload(e.target.files[0]);
        }
    });

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--primary)';
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.style.borderColor = 'var(--glass-border)';
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        if (e.dataTransfer.files.length > 0) {
            handleFileUpload(e.dataTransfer.files[0]);
        }
    });

    async function handleFileUpload(file) {
        showLoading('Compressing image...');
        const compressed = await compressImage(file);
        uploadImage(compressed);
    }

    // --- Camera Logic ---
    cameraBtn.addEventListener('click', async () => {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { facingMode: 'environment' }, 
                audio: false 
            });
            video.srcObject = stream;
            homePanel.classList.add('hidden');
            scanningPanel.classList.remove('hidden');
            startScanSimulation();
        } catch (err) {
            alert('Camera access denied or not available.');
            console.error(err);
        }
    });

    backBtn.addEventListener('click', stopCamera);

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }
        scanningPanel.classList.add('hidden');
        homePanel.classList.remove('hidden');
    }

    captureBtn.addEventListener('click', () => {
        const ctx = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0);
        const imageData = canvas.toDataURL('image/jpeg', 0.8);
        stopCamera();
        uploadImage(imageData, true);
    });

    // --- AI Simulation ---
    function startScanSimulation() {
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 10;
            if (progress >= 100) {
                progress = 100;
                clearInterval(interval);
                scanStatus.innerText = 'Palm Ready for Scan';
            }
            scanProgress.style.width = `${progress}%`;
            
            if (progress > 30 && progress < 60) scanStatus.innerText = 'Analyzing Lines...';
            if (progress > 60) scanStatus.innerText = 'Mapping Mounts...';
        }, 200);
    }

    // --- API Interaction ---
    async function uploadImage(data, isBase64 = false) {
        showLoading('Consulting AI Oracle...');
        
        const formData = new FormData();
        if (isBase64) {
            formData.append('image', data);
        } else {
            formData.append('palm_image', data);
        }

        try {
            const response = await fetch('upload.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            
            if (result.success) {
                displayResults(result);
            } else {
                alert('Error: ' + result.error);
                hideLoading();
            }
        } catch (err) {
            alert('Network error. Please try again.');
            hideLoading();
        }
    }

    function displayResults(data) {
        hideLoading();
        homePanel.classList.add('hidden');
        scanningPanel.classList.add('hidden');
        resultsPanel.classList.remove('hidden');

        // Update scores
        animateScore('energy-score', data.energy);
        animateScore('wealth-score', data.wealth);
        animateScore('love-score', data.love);

        // Clear and inject cards
        predictionCards.innerHTML = '';
        Object.values(data.predictions).forEach(pred => {
            const card = document.createElement('div');
            card.className = 'glass-panel swipe-card result-card';
            card.innerHTML = `
                <div class="card-title">${pred.title}</div>
                <div class="card-content">${pred.content}</div>
                <div class="mt-20" style="font-size: 0.8rem; color: var(--primary)">Match: ${pred.score}%</div>
            `;
            predictionCards.appendChild(card);
        });

        // Provide haptic feedback if available
        if ('vibrate' in navigator) {
            navigator.vibrate([100, 50, 100]);
        }
    }

    function animateScore(id, target) {
        let current = 0;
        const el = document.getElementById(id);
        const interval = setInterval(() => {
            current++;
            el.innerText = `${current}%`;
            if (current >= target) clearInterval(interval);
        }, 20);
    }

    // --- Utilities ---
    function showLoading(text) {
        document.getElementById('loading-text').innerText = text;
        loadingOverlay.classList.remove('hidden');
    }

    function hideLoading() {
        loadingOverlay.classList.add('hidden');
    }

    async function compressImage(file) {
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = (event) => {
                const img = new Image();
                img.src = event.target.result;
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    const MAX_WIDTH = 800;
                    const scale = MAX_WIDTH / img.width;
                    canvas.width = MAX_WIDTH;
                    canvas.height = img.height * scale;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob((blob) => {
                        resolve(blob);
                    }, 'image/jpeg', 0.7);
                };
            };
        });
    }

    // Restart logic
    document.getElementById('restart-btn').addEventListener('click', () => {
        resultsPanel.classList.add('hidden');
        homePanel.classList.remove('hidden');
    });

    // Download Logic (Simulated)
    document.getElementById('download-btn').addEventListener('click', () => {
        alert('Your reading has been saved to your profile!');
    });
});
