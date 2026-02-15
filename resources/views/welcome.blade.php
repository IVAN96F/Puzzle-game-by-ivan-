<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Animal Puzzle Ultimate (Laravel)</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #a29bfe;
            --accent: #00b894;
            --danger: #ff7675;
            --dark: #09090b;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text: #f1f2f6;
            --board-size: min(480px, 92vw);
        }

        * {
            box-sizing: border-box;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            margin: 0;
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at 10% 20%, #2d3436 0%, #000000 90%);
            color: var(--text);
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bg-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.3;
            z-index: -1;
            pointer-events: none;
        }

        /* APP CONTAINER */
        #app {
            width: 100%;
            max-width: 600px;
            height: 100%;
            position: relative;
        }

        /* SCREENS */
        .screen {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transform: scale(0.9) translateY(20px);
            transition: all 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
            padding: 20px;
        }

        .screen.active {
            opacity: 1;
            pointer-events: all;
            transform: scale(1) translateY(0);
        }

        /* UI ELEMENTS */
        h1 {
            font-size: 3rem;
            margin: 0 0 10px;
            text-align: center;
            background: linear-gradient(135deg, #fff 30%, var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        h2 {
            margin: 10px 0 20px;
            font-size: 1.5rem;
            text-align: center;
        }

        input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 15px;
            border-radius: 12px;
            width: 100%;
            max-width: 300px;
            font-size: 1.1rem;
            text-align: center;
            margin-bottom: 20px;
            outline: none;
            font-family: inherit;
            transition: 0.3s;
        }

        input:focus {
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.15);
        }

        .btn {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            color: white;
            padding: 15px 40px;
            font-size: 1rem;
            font-weight: 800;
            border-radius: 16px;
            margin: 8px;
            cursor: pointer;
            width: 100%;
            max-width: 250px;
            transition: 0.3s;
            backdrop-filter: blur(10px);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn:hover {
            background: var(--primary);
            transform: translateY(-3px);
            color: #000;
            border-color: transparent;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-danger:hover {
            background: var(--danger);
        }

        .btn-secondary {
            background: transparent;
            width: auto;
            font-size: 0.9rem;
            padding: 10px 20px;
        }

        /* SCROLLABLE LISTS (Admin/Leaderboard) */
        .scroll-list {
            width: 100%;
            max-width: 400px;
            max-height: 50vh;
            overflow-y: auto;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 16px;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            gap: 10px;
        }

        .list-item img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        .rank-row {
            display: grid;
            grid-template-columns: 40px 1fr 80px;
            text-align: left;
            padding: 10px;
        }

        .rank-1 {
            color: #ffd700;
            font-weight: bold;
        }

        .rank-2 {
            color: #c0c0c0;
        }

        .rank-3 {
            color: #cd7f32;
        }

        /* GAME UI */
        .thumbnails {
            display: flex;
            gap: 15px;
            padding: 10px;
            overflow-x: auto;
            width: 100%;
            max-width: 400px;
            margin-bottom: 20px;
            scrollbar-width: none;
        }

        .thumb {
            min-width: 70px;
            height: 70px;
            border-radius: 12px;
            cursor: pointer;
            border: 2px solid transparent;
            opacity: 0.6;
            transition: 0.3s;
            object-fit: cover;
        }

        .thumb.selected {
            border-color: var(--accent);
            opacity: 1;
            transform: scale(1.1);
        }

        .grid-options {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .grid-option {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .grid-option:hover {
            background: var(--primary);
            color: #000;
            transform: translateY(-5px);
        }

        /* BOARD */
        .game-header {
            width: var(--board-size);
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: bold;
        }

        #board {
            width: var(--board-size);
            height: var(--board-size);
            display: grid;
            gap: 2px;
            padding: 2px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }

        .tile {
            background-repeat: no-repeat;
            border-radius: 4px;
            cursor: grab;
            position: relative;
            transition: transform 0.2s cubic-bezier(0.2, 0.8, 0.2, 1);
            overflow: hidden;
        }

        /* Fixed double image issue */
        .tile::after {
            content: '';
            position: absolute;
            inset: 0;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            pointer-events: none;
        }

        .tile.dragging {
            z-index: 100;
            transform: scale(1.05);
            cursor: grabbing;
            border: 2px solid var(--accent);
        }

        /* MODALS */
        .modal {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.9);
            background: #1e1e1e;
            padding: 30px;
            border-radius: 20px;
            border: 1px solid #333;
            width: 90%;
            max-width: 400px;
            text-align: center;
            opacity: 0;
            pointer-events: none;
            transition: 0.3s;
            z-index: 200;
            box-shadow: 0 20px 50px black;
        }

        .modal.visible {
            opacity: 1;
            pointer-events: all;
            transform: translate(-50%, -50%) scale(1);
        }

        /* PREVIEW MODAL */
        #previewModal {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 300;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: 0.3s;
        }

        #previewModal.visible {
            opacity: 1;
            pointer-events: all;
        }

        #previewImg {
            width: 80%;
            max-width: 400px;
            border-radius: 12px;
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>

<body>

    <div class="bg-particles"></div>
    <div id="app">

        <!-- 1. LOGIN SCREEN -->
        <div id="loginScreen" class="screen active">
            <h1>PUZZLE<br>ULTIMATE</h1>
            <p style="opacity:0.6; margin-bottom:40px;">LOGIN TO PLAY</p>
            <input type="text" id="usernameInput" placeholder="Enter Username (or 'admin')"
                onkeypress="if(event.key==='Enter') tryLogin()">
            <button class="btn" onclick="tryLogin()">START</button>
        </div>

        <!-- 2. MAIN MENU (USER) -->
        <div id="menuScreen" class="screen">
            <h2 id="welcomeMsg">Welcome!</h2>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:20px;">
                <button class="btn"
                    style="height:120px; background: linear-gradient(135deg, var(--primary), var(--accent));"
                    onclick="loadCampaign()">
                    <span style="font-size:2rem;">🗺️</span><br>CAMPAIGN
                </button>
                <button class="btn" style="height:120px; background: linear-gradient(135deg, #fd79a8, #e84393);"
                    onclick="switchScreen('customGame')">
                    <span style="font-size:2rem;">🎮</span><br>FREE PLAY
                </button>
            </div>

            <button class="btn btn-secondary" onclick="showProfile()">👤 MY PROFILE</button>
            <button class="btn btn-secondary" onclick="showLeaderboard()">🏆 LEADERBOARD</button>
            <button class="btn btn-secondary" style="margin-top:10px; color:#ff7675;" onclick="logout()">LOGOUT</button>
        </div>

        <!-- 3. CAMPAIGN MAP -->
        <div id="campaignScreen" class="screen">
            <h2>CAMPAIGN MAP</h2>
            <div id="mapGrid" style="display:grid; grid-template-columns:repeat(3, 1fr); gap:15px; width:100%;">
                <!-- Levels injected by JS -->
            </div>
            <button class="btn btn-secondary" style="margin-top:20px;" onclick="switchScreen('menu')">BACK</button>
        </div>

        <!-- 4. PROFILE SCREEN -->
        <div id="profileScreen" class="screen">
            <h2>MY PROFILE</h2>
            <div style="text-align:center; margin-bottom:20px;">
                <div style="font-size:3rem;">⭐ <span id="totalStars">0</span></div>
                <p>Total Stars Earned</p>
            </div>
            <h3>Level Stats</h3>
            <div class="scroll-list" id="profileStats" style="height:200px;"></div>
            <button class="btn btn-secondary" onclick="switchScreen('menu')">BACK</button>
        </div>

        <!-- 5. LEADERBOARD -->
        <div id="leaderboardScreen" class="screen">
            <!-- (Existing Leaderboard Content) -->
            <h2>LEADERBOARD</h2>

            <div style="display:flex; gap:5px; margin-bottom:10px; background:rgba(255,255,255,0.1); padding:5px; border-radius:12px;"
                id="sortButtons">
                <button id="btnSortTime" class="btn btn-secondary" style="margin:0;"
                    onclick="renderLeaderboard(state.lastRankSize || 3, 'time')">⏱️ Time</button>
                <button id="btnSortMoves" class="btn btn-secondary" style="margin:0; opacity:0.5;"
                    onclick="renderLeaderboard(state.lastRankSize || 3, 'moves')">👟 Moves</button>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:15px;">
                <button class="btn btn-secondary" onclick="state.lastRankSize=3; renderLeaderboard(3)">3x3</button>
                <button class="btn btn-secondary" onclick="state.lastRankSize=4; renderLeaderboard(4)">4x4</button>
                <button class="btn btn-secondary" onclick="state.lastRankSize=5; renderLeaderboard(5)">5x5</button>
            </div>
            <div class="scroll-list" id="rankList"></div>
            <button class="btn" onclick="switchScreen('menu')">BACK</button>
        </div>

        <!-- CUSTOM GAME SELECTOR (Formerly Menu Content) -->
        <div id="customGame" class="screen">
            <h2>FREE PLAY</h2>
            <div class="thumbnails" id="userImageSlider"></div>
            <p style="opacity:0.7; font-size:0.9rem;">Select Image & Difficulty</p>

            <div class="grid-options">
                <div class="grid-option" onclick="startFreePlay(3)"><b>3x3</b></div>
                <div class="grid-option" onclick="startFreePlay(4)"><b>4x4</b></div>
                <div class="grid-option" onclick="startFreePlay(5)"><b>5x5</b></div>
            </div>
            <button class="btn btn-secondary" onclick="switchScreen('menu')">BACK</button>
        </div>

        <!-- ADMIN DASHBOARD (Keep as is) -->
        <div id="adminScreen" class="screen">
            <!-- ... (Keep existing admin content from original file if possible, or re-include) -->
            <h1>ADMIN DASHBOARD</h1>
            <p>Manage Puzzle Images</p>
            <div class="scroll-list" id="adminImageList"></div>
            <!-- ... -->
            <button class="btn btn-secondary" style="margin-top:20px; color:#ff7675;" onclick="logout()">LOGOUT</button>
        </div>

        <!-- 5. GAME SCREEN -->
        <div id="gameScreen" class="screen">
            <div class="game-header">
                <div class="stat-box" id="lvlDisplay">3x3</div>
                <div class="stat-box" style="color:var(--primary);">👟 <span id="moveCount">0</span></div>
                <div class="stat-box">⏱️ <span id="timer">00:00</span></div>
            </div>
            <div id="board"></div>

            <button class="btn btn-secondary" style="font-size:0.8rem; margin-top:15px; width:auto; padding:5px 15px;"
                onclick="showHint()">👁️ PEEK IMAGE</button>

            <div style="margin-top:10px; display:flex; gap:20px;">
                <button class="btn btn-secondary" onclick="switchScreen('menu'); stopTimer();">MENU</button>
                <button class="btn btn-secondary" onclick="startGame(state.gridSize)">RESTART</button>
            </div>
        </div>

        <!-- IMAGE PREVIEW MODAL -->
        <div id="previewModal">
            <h3 style="color:white; margin-top:0;">Memorize This!</h3>
            <img id="previewImg" src="">
            <p id="previewTimer" style="color:var(--accent); font-weight:bold;">3</p>
        </div>

        <!-- WIN MODAL -->
        <div class="modal" id="winModal">
            <h2 style="color:var(--accent);">CLEARED!</h2>
            <p>Time: <span id="finalTime" style="font-weight:bold; color:white;">00:00</span></p>
            <p>Moves: <span id="finalMoves" style="font-weight:bold; color:white;">0</span></p>
            <p id="newRecordMsg" style="color:#ffd700; display:none;">✨ NEW RECORD! ✨</p>
            <div style="display:flex; gap:10px; justify-content:center; margin-top:20px;">
                <button class="btn btn-secondary"
                    onclick="document.getElementById('winModal').classList.remove('visible'); switchScreen('menu');">MENU</button>
                <button class="btn"
                    onclick="document.getElementById('winModal').classList.remove('visible'); startGame(state.gridSize);">PLAY
                    AGAIN</button>
            </div>
        </div>

        <canvas id="confettiCanvas"
            style="position:fixed; top:0; left:0; width:100%; height:100%; pointer-events:none; z-index:150;"></canvas>

    </div>

    <audio id="sfx-swap" src="https://assets.mixkit.co/sfx/preview/mixkit-game-ball-tap-2073.mp3"></audio>
    <audio id="sfx-win" src="https://assets.mixkit.co/sfx/preview/mixkit-winning-chimes-2015.mp3"></audio>

    <script>
        // --- DATA & STATE ---
        const state = {
            user: null,
            gridSize: 3,
            currentImage: null,
            tiles: [],
            seconds: 0,
            moves: 0,
            timerId: null,
            images: [],
        };

        // --- NAVIGATION ---
        const screens = {
            login: document.getElementById('loginScreen'),
            menu: document.getElementById('menuScreen'),
            admin: document.getElementById('adminScreen'),
            leaderboard: document.getElementById('leaderboardScreen'),
            game: document.getElementById('gameScreen'),
            campaign: document.getElementById('campaignScreen'),
            profile: document.getElementById('profileScreen'),
            customGame: document.getElementById('customGame')
        };

        function switchScreen(name) {
            Object.values(screens).forEach(s => s.classList.remove('active'));
            if (screens[name]) screens[name].classList.add('active');
        }

        // --- FETCH HELPERS ---
        async function fetchImages() {
            const res = await fetch('/api/images');
            const data = await res.json();
            state.images = data;
            // Also fallback if empty
            if (state.images.length === 0) state.images = ["https://images.unsplash.com/photo-1546182990-dced7187a68d?w=400"];
        }

        // --- LOGIN SYSTEM ---
        function tryLogin() {
            const input = document.getElementById('usernameInput');
            const username = input.value.trim();
            if (!username) return alert("Please enter a username!");

            state.user = username;

            fetchImages().then(() => {
                if (username.toLowerCase() === 'admin') {
                    window.location.href = '/admin';
                } else {
                    document.getElementById('welcomeMsg').innerText = `Welcome, ${username}!`;
                    loadUserMenu();
                    switchScreen('menu');
                }
            }).catch(e => {
                console.error("Login Error", e);
                // Fallback login logic
                state.images = ["https://images.unsplash.com/photo-1546182990-dced7187a68d?w=400"];
                document.getElementById('welcomeMsg').innerText = `Welcome, ${username}!`;
                loadUserMenu();
                switchScreen('menu');
            });
            input.value = '';
        }

        function logout() {
            state.user = null;
            switchScreen('login');
        }

        function loadUserMenu() {
            const slider = document.getElementById('userImageSlider');
            slider.innerHTML = '';
            state.images.forEach((src, idx) => {
                const img = document.createElement('img');
                img.src = src;
                img.className = 'thumb';
                // Auto Select First
                if (idx === 0 || src === state.currentImage) {
                    if (!state.currentImage) state.currentImage = src;
                    img.classList.add('selected');
                }
                img.onclick = () => {
                    document.querySelectorAll('.thumb').forEach(t => t.classList.remove('selected'));
                    img.classList.add('selected');
                    state.currentImage = src;
                };
                slider.appendChild(img);
            });
        }

        // --- LEADERBOARD & HINT ---
        let currentSort = 'time';

        function showLeaderboard() {
            switchScreen('leaderboard');
            renderLeaderboard(3);
        }

        async function renderLeaderboard(size, sort = null) {
            if (sort) currentSort = sort;

            // Visual Toggle
            const btnTime = document.getElementById('btnSortTime');
            const btnMoves = document.getElementById('btnSortMoves');
            if (btnTime && btnMoves) {
                btnTime.style.opacity = currentSort === 'time' ? '1' : '0.5';
                btnMoves.style.opacity = currentSort === 'moves' ? '1' : '0.5';
            }

            const list = document.getElementById('rankList');
            list.innerHTML = `<h3 style="text-align:center;">Loading...</h3>`;

            try {
                const res = await fetch(`/api/leaderboard/${size}?sort=${currentSort}`);
                const scores = await res.json();

                const label = currentSort === 'time' ? 'Fastest Time' : 'Fewest Moves';
                list.innerHTML = `<h3 style="text-align:center; margin-top:0;">Top ${size}x${size} (${label})</h3>
                                          <div style="display:grid; grid-template-columns:30px 1fr 60px 40px; padding:5px; font-size:0.8rem; opacity:0.7; border-bottom:1px solid white;">
                                            <span>#</span><span>Name</span><span>Time</span><span>Mvs</span>
                                          </div>`;

                if (scores.length === 0) {
                    list.innerHTML += `<p style="text-align:center; opacity:0.5; margin-top:20px;">No records yet.</p>`;
                    return;
                }

                scores.forEach((s, i) => {
                    const row = document.createElement('div');
                    row.className = `rank-row rank-${i + 1}`;
                    row.style.gridTemplateColumns = '30px 1fr 60px 40px'; // Override CSS
                    row.innerHTML = `
                            <span>#${i + 1}</span>
                            <span style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${s.name}</span>
                            <span>${formatTime(s.time)}</span>
                            <span>${s.moves || '-'}</span>
                        `;
                    list.appendChild(row);
                });
            } catch (e) {
                console.error(e);
                list.innerHTML = "Error loading scores.";
            }
        }

        async function saveScore() {
            try {
                await fetch('/api/score', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        name: state.user,
                        level: state.gridSize,
                        time: state.seconds,
                        moves: state.moves
                    })
                });
                document.getElementById('newRecordMsg').style.display = 'block';
            } catch (e) {
                console.error(e);
            }
        }

        function showHint() {
            const modal = document.getElementById('previewModal');
            document.getElementById('previewImg').src = state.currentImage;
            modal.classList.add('visible');

            let timeLeft = 3;
            document.getElementById('previewTimer').innerText = timeLeft;

            const hintInterval = setInterval(() => {
                timeLeft--;
                document.getElementById('previewTimer').innerText = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(hintInterval);
                    modal.classList.remove('visible');
                }
            }, 1000);
        }

        // --- CAMPAIGN & PROFILE SYSTEM (V2.0) ---
        async function loadCampaign() {
            try {
                const res = await fetch(`/api/profile/${state.user}`);
                const data = await res.json();
                const profile = data.profile;
                const levels = data.campaign_config;

                const grid = document.getElementById('mapGrid');
                grid.innerHTML = '';

                Object.entries(levels).forEach(([id, cfg]) => {
                    const unlocked = id <= profile.max_level;
                    const stats = profile.levels[id] || {};
                    const stars = stats.stars || 0;

                    const card = document.createElement('div');
                    card.className = 'grid-option';
                    card.style.opacity = unlocked ? '1' : '0.4';
                    card.style.pointerEvents = unlocked ? 'all' : 'none';
                    card.style.height = '110px';
                    card.style.background = unlocked ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.5)';

                    card.innerHTML = `
                        <div style="font-size:1.5rem; margin-bottom:5px;">${unlocked ? id : '🔒'}</div>
                        <div style="font-size:0.7rem; opacity:0.8;">${cfg.name}</div>
                        <div style="color:#ffd700; margin-top:5px; font-size:0.9rem;">${"⭐".repeat(stars)}</div>
                    `;
                    card.onclick = () => startCampaignLevel(id, cfg);
                    grid.appendChild(card);
                });
                switchScreen('campaign');
            } catch (e) {
                console.error("Campaign Load Error", e);
                alert("Could not load campaign. Please try again.");
            }
        }

        async function showProfile() {
            try {
                const res = await fetch(`/api/profile/${state.user}`);
                const data = await res.json();

                document.getElementById('totalStars').innerText = data.profile.stars;

                const list = document.getElementById('profileStats');
                list.innerHTML = '';

                if (Object.keys(data.profile.levels).length === 0) {
                    list.innerHTML = '<p style="text-align:center; opacity:0.5;">No levels completed yet.</p>';
                } else {
                    Object.entries(data.profile.levels).forEach(([lid, stats]) => {
                        const r = document.createElement('div');
                        r.className = 'list-item';
                        r.innerHTML = `<span>Level ${lid}</span> <span>${stats.stars}⭐</span>`;
                        list.appendChild(r);
                    });
                }
                switchScreen('profile');
            } catch (e) { console.error(e); }
        }

        function startCampaignLevel(id, cfg) {
            state.isCampaign = true;
            state.campaignLevelId = id;
            state.gridSize = cfg.grid;

            // Auto Select Image for Campaign
            if (state.images.length > 0) {
                const idx = (id - 1) % state.images.length;
                state.currentImage = state.images[idx];
            }

            startGame(cfg.grid);
            document.getElementById('lvlDisplay').innerText = `Lvl ${id}`;
        }


        function startFreePlay(size) {
            state.isCampaign = false;
            state.gridSize = size;
            startGame(size);
        }

        // --- GAME ENGINE ---
        function startGame(size) {
            // Logic handled by initBoard mostly
            // Just ensure UI is refreshed
            if (!state.isCampaign) document.getElementById('lvlDisplay').innerText = `${size}x${size}`;

            switchScreen('game');
            document.getElementById('winModal').classList.remove('visible');
            initBoard();
            startTimer();
        }

        function updateMoves() {
            document.getElementById('moveCount').innerText = state.moves;
        }

        function initBoard() {
            const board = document.getElementById('board');
            board.innerHTML = '';
            board.style.gridTemplateColumns = `repeat(${state.gridSize}, 1fr)`;

            state.tiles = [];
            const count = state.gridSize * state.gridSize;

            for (let i = 0; i < count; i++) state.tiles.push(i);

            // Shuffle
            let shuffled = false;
            while (!shuffled) {
                for (let i = count - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [state.tiles[i], state.tiles[j]] = [state.tiles[j], state.tiles[i]];
                }
                if (!state.tiles.every((v, i) => v === i)) shuffled = true;
            }

            render();
        }

        function render() {
            const board = document.getElementById('board');
            board.innerHTML = '';

            state.tiles.forEach((targetVal, currentIdx) => {
                const tile = document.createElement('div');
                tile.className = 'tile';

                const sizePct = state.gridSize * 100;
                const row = Math.floor(targetVal / state.gridSize);
                const col = targetVal % state.gridSize;
                const xPct = (col / (state.gridSize - 1)) * 100;
                const yPct = (row / (state.gridSize - 1)) * 100;

                tile.style.backgroundImage = `url('${state.currentImage}')`;
                tile.style.backgroundSize = `${sizePct}% ${sizePct}%`;
                tile.style.backgroundPosition = `${xPct}% ${yPct}%`;

                // Events
                tile.draggable = true;
                tile.ondragstart = e => { e.dataTransfer.setData('text/plain', currentIdx); e.target.classList.add('dragging'); };
                tile.ondragover = e => e.preventDefault();
                tile.ondrop = e => {
                    e.preventDefault();
                    const srcIdx = parseInt(e.dataTransfer.getData('text/plain'));
                    swap(srcIdx, currentIdx);
                };
                tile.ondragend = e => e.target.classList.remove('dragging');

                // Touch (Simplified)
                tile.ontouchstart = e => { window.touchSrc = currentIdx; tile.classList.add('dragging'); };
                tile.ontouchend = e => {
                    tile.classList.remove('dragging');
                    const touch = e.changedTouches[0];
                    const target = document.elementFromPoint(touch.clientX, touch.clientY);
                    if (target && target.classList.contains('tile')) {
                        const allTiles = Array.from(board.children);
                        const tgtIdx = allTiles.indexOf(target);
                        if (tgtIdx !== -1 && window.touchSrc !== undefined) swap(window.touchSrc, tgtIdx);
                    }
                };

                board.appendChild(tile);
            });
        }

        function swap(i1, i2) {
            if (i1 === i2) return;
            state.moves++;
            updateMoves();

            [state.tiles[i1], state.tiles[i2]] = [state.tiles[i2], state.tiles[i1]];
            document.getElementById('sfx-swap').currentTime = 0;
            document.getElementById('sfx-swap').play().catch(() => { });
            render();
            checkWin();
        }

        async function checkWin() {
            if (state.tiles.every((v, i) => v === i)) {
                stopTimer();
                document.getElementById('sfx-win').play().catch(() => { });

                if (state.isCampaign) {
                    try {
                        const res = await fetch('/api/progress', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                            body: JSON.stringify({
                                name: state.user,
                                level_id: state.campaignLevelId,
                                time: state.seconds,
                                moves: state.moves
                            })
                        });
                        const data = await res.json();

                        // Show Stars Message
                        const stars = data.stars_earned || 1;
                        const msg = document.getElementById('newRecordMsg');
                        msg.innerHTML = `${"⭐".repeat(stars)}<br>Level Complete!`;
                        msg.style.display = 'block';

                    } catch (e) { console.error("Save Progress Failed", e); }
                } else {
                    saveScore();
                }

                document.getElementById('finalTime').innerText = formatTime(state.seconds);
                document.getElementById('finalMoves').innerText = state.moves;
                document.getElementById('winModal').classList.add('visible');
                fireConfetti();
            }
        }

        // --- UTILS ---
        function startTimer() {
            stopTimer();
            state.seconds = 0;
            document.getElementById('timer').innerText = "00:00";
            state.timerId = setInterval(() => {
                state.seconds++;
                document.getElementById('timer').innerText = formatTime(state.seconds);
            }, 1000);
        }
        function stopTimer() { clearInterval(state.timerId); }
        function formatTime(s) { return (Math.floor(s / 60) + "").padStart(2, '0') + ":" + (s % 60 + "").padStart(2, '0'); }

        function fireConfetti() {
            const c = document.getElementById('confettiCanvas');
            c.width = window.innerWidth; c.height = window.innerHeight;
            const ctx = c.getContext('2d');
            const p = Array(100).fill().map(() => ({ x: Math.random() * c.width, y: -20, v: Math.random() * 5 + 2, c: `hsl(${Math.random() * 360},100%,50%)` }));
            function d() {
                ctx.clearRect(0, 0, c.width, c.height);
                p.forEach(k => { k.y += k.v; ctx.fillStyle = k.c; ctx.fillRect(k.x, k.y, 6, 6); });
                if (p[0].y < c.height) requestAnimationFrame(d);
            }
            d();
        }
    </script>
</body>

</html>