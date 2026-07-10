<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jplayz - Galactic Premium Store</title>
    <style>
        :root {
            --bg-color: #05060a;
            --surface-color: #0b0d16;
            --surface-card: #131724;
            --text-main: #f8f9fa;
            --text-sub: #8fa0b5;
            --accent-blue: #3b82f6;
            --accent-glow: rgba(59, 130, 246, 0.25);
            --accent-green: #10b981;
            --accent-star: #fbbf24;
            --border-color: #1e2438;
            --radius-main: 16px;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
            opacity: 0;
            animation: fadeInBody 0.4s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }

        @keyframes fadeInBody { to { opacity: 1; } }

        /* HEADER & SEARCH */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            background-color: rgba(11, 13, 22, 0.85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid var(--border-color);
            gap: 15px;
        }

        .header-left { display: flex; align-items: center; gap: 12px; }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 22px;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, #fff, var(--text-sub));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            cursor: pointer;
        }
        
        .jack-logo-img {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--border-color);
        }

        .search-wrapper { flex: 1; max-width: 320px; }
        .search-input {
            width: 100%; padding: 10px 16px; background: rgba(5, 6, 10, 0.6);
            border: 1px solid var(--border-color); border-radius: 22px; color: white; outline: none;
            font-size: 14px; transition: all 0.25s ease; box-sizing: border-box;
        }
        .search-input:focus { border-color: var(--accent-blue); background: var(--surface-card); }

        .menu-toggle { font-size: 24px; cursor: pointer; color: var(--text-sub); transition: color 0.2s; }
        .menu-toggle:hover { color: var(--text-main); }

        /* DRAWER */
        .drawer-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6); z-index: 150; display: none;
            backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);
        }
        .nav-drawer {
            position: fixed; top: 0; right: 0; bottom: 0; width: 280px;
            background: var(--surface-color); z-index: 160; display: flex;
            flex-direction: column; padding: 24px; box-sizing: border-box;
            border-left: 1px solid var(--border-color);
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.25, 1, 0.5, 1);
        }
        .nav-drawer.open { transform: translateX(0); }
        .drawer-header { font-size: 18px; font-weight: 700; margin-bottom: 25px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; display: flex; justify-content: space-between; align-items: center; }

        .user-badge-card { background: var(--surface-card); padding: 20px 16px; border-radius: var(--radius-main); margin-bottom: 25px; border: 1px solid var(--border-color); text-align: center; }
        .drawer-avatar { width: 54px; height: 54px; border-radius: 50%; background: linear-gradient(135deg, var(--accent-blue), #5145cd); margin: 0 auto 12px auto; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px; color: #fff; }

        .dark-btn {
            background: linear-gradient(135deg, var(--accent-blue), #1d4ed8); 
            color: white; border: none; padding: 12px 24px; border-radius: 12px; cursor: pointer;
            font-weight: 600; font-size: 14px; transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 12px var(--accent-glow);
        }
        .dark-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 16px var(--accent-glow); }

        /* PILLS FILTER */
        .pills-container { display: flex; gap: 10px; padding: 16px; overflow-x: auto; white-space: nowrap; }
        .pills-container::-webkit-scrollbar { display: none; }
        .pill { background-color: var(--surface-color); color: var(--text-sub); padding: 8px 18px; border-radius: 20px; font-size: 13px; font-weight: 600; border: 1px solid var(--border-color); cursor: pointer; transition: all 0.2s ease; }
        .pill.active { background: var(--text-main); color: var(--bg-color); border-color: transparent; }

        .main-content { flex: 1; padding: 0 16px 100px 16px; max-width: 600px; margin: 0 auto; width: 100%; box-sizing: border-box; }
        .section-title { font-size: 18px; font-weight: 700; margin-bottom: 18px; color: var(--text-main); display: flex; align-items: center; justify-content: space-between; }

        .back-feed-btn { background: var(--surface-card); color: var(--text-main); border: 1px solid var(--border-color); padding: 6px 12px; border-radius: 12px; font-size: 12px; cursor: pointer; display: none; }

        /* APPS LIST */
        .apps-list { display: flex; flex-direction: column; gap: 14px; }
        .app-row {
            display: flex; align-items: center; gap: 16px; cursor: pointer; padding: 14px;
            background: var(--surface-color); border-radius: var(--radius-main); border: 1px solid var(--border-color);
            transition: transform 0.25s cubic-bezier(0.25, 1, 0.5, 1), background-color 0.2s;
        }
        .app-row:hover { background: var(--surface-card); transform: translateY(-2px); }
        .app-icon { width: 62px; height: 62px; border-radius: 14px; object-fit: cover; background: var(--surface-card); }
        .app-details { flex: 1; }
        .app-title { font-size: 15px; font-weight: 700; margin: 0; color: var(--text-main); }
        .app-meta { font-size: 12px; color: var(--text-sub); margin: 3px 0; }

        /* BOTTOM NAV */
        .bottom-nav {
            position: fixed; bottom: 0; left: 0; right: 0; background-color: rgba(11, 13, 22, 0.9);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); display: flex; justify-content: space-around; padding: 10px 0 20px 0; 
            border-top: 1px solid var(--border-color); z-index: 100;
        }
        .nav-item { display: flex; flex-direction: column; align-items: center; gap: 6px; color: var(--text-sub); font-size: 12px; font-weight: 600; cursor: pointer; width: 45%; }
        .nav-icon-wrapper { padding: 6px 24px; border-radius: 20px; display: flex; align-items: center; justify-content: center; transition: transform 0.2s, background-color 0.2s; }
        .nav-item.active { color: var(--text-main); }
        .nav-item.active .nav-icon-wrapper { background-color: var(--accent-blue); color: white; transform: translateY(-2px); }
        .nav-icon { width: 22px; height: 22px; fill: currentColor; }

        /* SCROLLABLE DETAILED SCREEN */
        .fullscreen-screen { 
            display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; 
            background: var(--bg-color); z-index: 200; flex-direction: column; padding: 24px; 
            box-sizing: border-box; overflow-y: auto;
            transform: translateY(40px); opacity: 0;
            transition: transform 0.3s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease;
        }
        .fullscreen-screen.active { transform: translateY(0); opacity: 1; }
        .back-arrow { font-size: 26px; cursor: pointer; color: var(--text-main); margin-bottom: 20px; width: 40px; }
        
        .app-detail-header { display: flex; gap: 20px; align-items: center; margin-bottom: 25px; }
        .detail-icon { width: 88px; height: 88px; border-radius: 20px; object-fit: cover; box-shadow: 0 8px 25px rgba(0,0,0,0.5); }
        .detail-title { font-size: 22px; font-weight: 800; margin: 0; }
        
        .company-link { color: var(--accent-blue); display: inline-block; font-weight: 700; font-size: 13px; margin: 4px 0; cursor: pointer; }
        .company-link:hover { color: #60a5fa; text-decoration: underline; }

        /* थंबनेल गैलरी को बड़ा और साफ करने के लिए */
.media-carousel { 
    display: flex; 
    gap: 16px; 
    overflow-x: auto; 
    padding: 10px 0; 
    margin-bottom: 25px; 
    width: 100%;
}

.media-item { 
    flex: 0 0 100%;    /* यह पूरी चौड़ाई लेगा */
    aspect-ratio: 16 / 9; /* यह इसे फिक्स 16:9 रेश्यो में रखेगा */
    width: 100%;
    object-fit: contain; /* पूरी फोटो दिखाएगा, कटेगी नहीं */
    background: #000;    /* बैकग्राउंड काला रखेगा */
    border-radius: 12px; 
    border: 1px solid var(--border-color); 
}



        
        .action-dock-box { margin: 20px 0; display: flex; flex-direction: column; width: 100%; gap: 12px; }
        .store-install-btn {
            width: 100%; background: #00a65a; color: white; border: none; padding: 14px; border-radius: 25px; font-weight: 700; font-size: 15px; cursor: pointer;
        }
        .store-install-btn:hover { background: #00c06a; transform: translateY(-1px); }

        .review-btn { background: var(--surface-card); border: 1px solid var(--border-color); color: var(--accent-blue); width: 100%; padding: 12px; border-radius: 12px; font-weight: 600; cursor: pointer; }

        /* LIVE REVIEWS */
        .reviews-display-block { margin-top: 25px; border-top: 1px solid var(--border-color); padding-top: 20px; }
        .review-log-card { background: var(--surface-color); border: 1px solid var(--border-color); padding: 14px; border-radius: 12px; margin-bottom: 12px; }
        .review-log-stars { color: var(--accent-star); font-size: 13px; font-weight: bold; margin-bottom: 6px; }
        .review-log-text { color: var(--text-main); font-size: 13px; line-height: 1.5; margin: 0; }

        /* STARS */
        .star-rating-row { display: flex; gap: 8px; justify-content: center; margin: 15px 0; font-size: 32px; }
        .interactive-star { cursor: pointer; color: #3a3f58; transition: transform 0.15s, color 0.15s; }
        .interactive-star.active { color: var(--accent-star); transform: scale(1.1); }

        /* MODALS */
        .modal { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.75); z-index: 250; justify-content: center; align-items: center; padding: 20px; backdrop-filter: blur(4px); }
        .modal-content { background: var(--surface-color); padding: 24px; border-radius: var(--radius-main); width: 100%; max-width: 380px; border: 1px solid var(--border-color); box-shadow: 0 15px 35px rgba(0,0,0,0.5); }
        .admin-input, .admin-textarea {
            width: 100%; padding: 12px; margin-top: 10px; background: var(--bg-color); border: 1px solid var(--border-color);
            color: white; border-radius: 10px; box-sizing: border-box; font-size: 14px; outline: none;
        }
        .admin-textarea { height: 80px; resize: none; }
        
        .admin-manage-list { margin-top: 15px; border-top: 1px solid var(--border-color); padding-top: 15px; max-height: 180px; overflow-y: auto; }
        .manage-item-row { display: flex; justify-content: space-between; align-items: center; background: var(--bg-color); padding: 8px 12px; border-radius: 8px; margin-bottom: 8px; border: 1px solid var(--border-color); font-size: 13px; }
        .delete-icon-btn { background: #ef4444; color: white; border: none; padding: 4px 10px; border-radius: 6px; cursor: pointer; font-size: 11px; font-weight: bold; }

        /* NEW ADMIN PANEL IMAGE PREVIEW STYLES */
        .admin-img-preview {
            width: 60px; height: 60px; border-radius: 8px; object-fit: cover;
            margin-top: 6px; display: none; border: 1px solid var(--border-color);
        }
        .admin-screenshot-preview-container {
            display: flex; gap: 8px; flex-wrap: wrap; margin-top: 6px;
        }
        .admin-screenshot-preview {
            width: 70px; height: 45px; border-radius: 6px; object-fit: cover;
            display: none; border: 1px solid var(--border-color);
        }
    </style>
</head>
<body>

    <header class="header" id="mainHeaderApp">
        <div class="header-left">
            <div class="logo-container" id="logoContainerId" onclick="resetToHomeFeed()">
                <img src="logo2.jpg" alt="⚡" class="jack-logo-img" id="jackLogoImgId" onerror="this.src='https://via.placeholder.com/36/2f69ff/fff?text=J'">
                <span id="logoTextLabel">Jplayz</span>
            </div>
        </div>
        <div class="search-wrapper" id="searchWrapperBox">
            <input type="text" id="searchInput" class="search-input" placeholder="Search apps, games..." oninput="searchApps()">
        </div>
        <div class="header-right" id="headerRightMenu">
            <div class="menu-toggle" onclick="toggleDrawer(true)">☰</div>
        </div>
    </header>

    <div class="drawer-overlay" id="drawerOverlay" onclick="toggleDrawer(false)"></div>
    <div class="nav-drawer" id="navDrawer">
        <div class="drawer-header">
            <span>Menu Dashboard</span>
            <span style="cursor:pointer; font-size:24px;" onclick="toggleDrawer(false)">×</span>
        </div>
        
        <div class="user-badge-card">
            <div class="drawer-avatar" id="avatarLetter">?</div>
            <h4 id="profileNameString" style="margin:5px 0; font-size:15px; font-weight:700;">Guest Profile</h4>
            <p id="profileCompanyString" style="margin:0 0 4px 0; font-size:13px; color:var(--accent-blue); font-weight:600;"></p>
            <p id="profileEmailString" style="margin:0 0 16px 0; font-size:12px; color:var(--text-sub);">Sign in to save profile logs</p>
            <button class="dark-btn" style="width:100%; padding:8px 12px;" id="loginTriggerBtn" onclick="openModal('accountModal')">Sign In</button>
        </div>

        <div style="margin-top: auto;">
            <button class="dark-btn" style="background: var(--surface-card); border: 1px solid var(--border-color); width:100%;" onclick="triggerAdminPanel()">🔒 Admin Control</button>
        </div>
    </div>

    <div class="pills-container" id="pillsContainer">
        <div class="pill active" onclick="filterCategory('all', this)">All Items</div>
        <div class="pill" onclick="filterCategory('Action', this)">Action</div>
        <div class="pill" onclick="filterCategory('Adventure', this)">Adventure</div>
        <div class="pill" onclick="filterCategory('Racing', this)">Racing</div>
        <div class="pill" onclick="filterCategory('Puzzle', this)">Puzzle</div>
    </div>

    <main class="main-content">
        <h3 class="section-title">
            <span id="sectionMainTitle">Available Database Deploys</span>
            <button class="back-feed-btn" id="backToFeedActionBtn" onclick="resetToHomeFeed()">← Back to Store</button>
        </h3>
        <div class="apps-list" id="appsListContainer"></div>
    </main>

    <nav class="bottom-nav" id="bottomNavigationDock">
        <div class="nav-item active" onclick="switchMainTab('Games', this)">
            <div class="nav-icon-wrapper">
                <svg class="nav-icon" viewBox="0 0 24 24"><path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-10 7H8v3H6v-3H3v-2h3V8h2v3h3v2zm4.5 2c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5z"/></svg>
            </div>
            Games
        </div>
        <div class="nav-item" onclick="switchMainTab('Apps', this)">
            <div class="nav-icon-wrapper">
                <svg class="nav-icon" viewBox="0 0 24 24"><path d="M4 8h4V4H4v4zm6 12h4v-4h-4v4zm-6 0h4v-4H4v4z"/></svg>
            </div>
            Apps
        </div>
    </nav>

    <div class="fullscreen-screen" id="appDetailsView">
        <div class="back-arrow" onclick="closeAllScreens()">←</div>
        
        <div class="app-detail-header">
            <img src="" id="detIcon" class="detail-icon" alt="">
            <div>
                <h3 id="detTitle" class="detail-title">Title</h3>
                <div class="company-link" id="detCompany" onclick="filterByPublisherCompany(this.innerText)"></div>
                <div style="color:var(--accent-star); font-size:13px; font-weight:700; margin: 2px 0;" id="detRatingBadge">⭐ 5.0 (0 reviews)</div>
                <p id="detSize" style="font-size:12px; color:var(--text-sub); margin:0;"></p>
            </div>
        </div>

        <div class="media-carousel" id="detMediaCarousel"></div>

        <div class="action-dock-box">
            <button class="store-install-btn" id="mainInstallActionBtn" onclick="directRedirectToTargetLink()">Install</button>
            <div class="review-trigger-section">
                <button class="review-btn" onclick="openModal('reviewModal')">⭐ Write a Review / Rate App</button>
            </div>
        </div>

        <h4 style="border-top:1px solid var(--border-color); padding-top:20px; font-weight:700; font-size:15px; margin-bottom:8px;">Description</h4>
        <p style="color:var(--text-sub); font-size:13px; line-height:1.6; margin-bottom: 25px;" id="detDesc"></p>

        <div class="reviews-display-block">
            <h4 style="font-weight:700; font-size:15px; margin:0 0 15px 0;">User Reviews Log</h4>
            <div id="commentsLayoutContainer"></div>
        </div>
    </div>

    <div class="modal" id="reviewModal">
        <div class="modal-content">
            <h3 style="margin:0 0 5px 0; font-weight:700;">Submit Feedback</h3>
            <p style="font-size:12px; color:var(--text-sub); margin:0;">Tap stars to assign ratings value</p>
            
            <div class="star-rating-row">
                <span class="interactive-star" data-value="1" onclick="assignStarValue(1)">★</span>
                <span class="interactive-star" data-value="2" onclick="assignStarValue(2)">★</span>
                <span class="interactive-star" data-value="3" onclick="assignStarValue(3)">★</span>
                <span class="interactive-star" data-value="4" onclick="assignStarValue(4)">★</span>
                <span class="interactive-star" data-value="5" onclick="assignStarValue(5)">★</span>
            </div>

            <textarea class="admin-textarea" id="reviewText" placeholder="Write feedback logs description here..."></textarea>
            <button class="dark-btn" style="width:100%; margin-top:16px;" onclick="submitStarReviewPayload()">Post Review</button>
            <button class="dark-btn" style="background:transparent; color:var(--text-sub); margin-top:5px; width:100%;" onclick="closeModal('reviewModal')">Cancel</button>
        </div>
    </div>

    <div class="modal" id="accountModal">
        <div class="modal-content">
            <h3 style="margin:0 0 10px 0; font-weight:700;">Create Jplayz Profile</h3>
            <input type="text" id="accName" class="admin-input" placeholder="Gamer Tag Name">
            <input type="text" id="accCompany" class="admin-input" placeholder="Company Name (Publisher Identifier)">
            <input type="email" id="accEmail" class="admin-input" placeholder="Email Address">
            <button class="dark-btn" style="width:100%; margin-top:16px;" onclick="saveUserAccount()">Sync Profile</button>
            <button class="dark-btn" style="background:transparent; color:var(--text-sub); margin-top:5px; width:100%;" onclick="closeModal('accountModal')">Cancel</button>
        </div>
    </div>

    <div class="modal" id="passModal">
        <div class="modal-content">
            <h3 style="margin:0 0 10px 0; font-weight:700;">Admin Terminal Authorization</h3>
            <input type="password" id="gateKey" class="admin-input" placeholder="Enter Security Passkey">
            <button class="dark-btn" style="width:100%; margin-top:16px;" onclick="verifyGateKey()">Authorize</button>
            <button class="dark-btn" style="background:transparent; color:var(--text-sub); margin-top:5px; width:100%;" onclick="closeModal('passpassModalModal')">Close</button>
        </div>
    </div>

    <div class="modal" id="uploadModal">
        <div class="modal-content" style="max-height:85vh; overflow-y:auto;">
            <h3 style="margin:0 0 10px 0; font-weight:700;">Inject Package Bundle</h3>
            <p id="adminAutoCompanyFlag" style="font-size:12px; color:var(--accent-blue); margin:0 0 12px 0; font-weight:600;"></p>
            
            <input type="text" id="newAppName" class="admin-input" placeholder="App/Game Title Name">
            
            <div style="margin-top:12px;">
                <label style="font-size:12px; color:var(--text-sub);">App Icon Thumbnail:</label>
                <input type="file" id="newAppIconFile" accept="image/*" style="margin-top:4px; width:100%;" onchange="previewAdminImage(this, 'iconPreview')">
                <img id="iconPreview" class="admin-img-preview" alt="Icon Preview">
            </div>

            <input type="text" id="newAppSize" class="admin-input" placeholder="File Size (e.g. 115 MB)">
            <input type="text" id="newAppUrl" class="admin-input" placeholder="Target Download Asset URL">
            <textarea id="newAppDesc" class="admin-textarea" placeholder="Provide description..."></textarea>
            
            <div style="margin-top:14px; border-top:1px dashed var(--border-color); padding-top:10px;">
                <label style="font-size:12px; color:var(--accent-blue); font-weight:700;">Gallery Media Upload (Up to 4 Screenshots):</label>
                
                <input type="file" id="mediaFile1" accept="image/*" style="margin-top:8px; width:100%;" onchange="previewAdminImage(this, 'screenPreview1')">
                <input type="file" id="mediaFile2" accept="image/*" style="margin-top:5px; width:100%;" onchange="previewAdminImage(this, 'screenPreview2')">
                <input type="file" id="mediaFile3" accept="image/*" style="margin-top:5px; width:100%;" onchange="previewAdminImage(this, 'screenPreview3')">
                <input type="file" id="mediaFile4" accept="image/*" style="margin-top:5px; width:100%;" onchange="previewAdminImage(this, 'screenPreview4')">
                
                <div class="admin-screenshot-preview-container">
                    <img id="screenPreview1" class="admin-screenshot-preview" alt="P1">
                    <img id="screenPreview2" class="admin-screenshot-preview" alt="P2">
                    <img id="screenPreview3" class="admin-screenshot-preview" alt="P3">
                    <img id="screenPreview4" class="admin-screenshot-preview" alt="P4">
                </div>
            </div>

            <select id="newAppTab" class="admin-input" style="margin-top:14px;">
                <option value="Games">Classify inside Games Tab</option>
                <option value="Apps">Classify inside Apps Tab</option>
            </select>

            <button class="dark-btn" style="width:100%; margin-top:20px;" onclick="processAndSavePackage()">Stream Content Live</button>

            <h3 style="margin:25px 0 10px 0; font-weight:700; border-top:1px solid var(--border-color); padding-top:15px;">Manage Database Items</h3>
            <div class="admin-manage-list" id="adminManageListContainer"></div>

            <button class="dark-btn" style="background:transparent; color:var(--text-sub); margin-top:15px; width:100%;" onclick="closeModal('uploadModal')">Exit Panel</button>
        </div>
    </div>

    <script>
        let currentActiveTab = "Games";
        let selectedCategoryFilter = "all";
        let currentTargetAppItem = null;
        let selectedReviewStarScore = 5;

        // NEW: LIVE IMAGE PREVIEW GENERATOR FOR ADMIN PANEL
        function previewAdminImage(inputElement, targetImgId) {
            const previewImg = document.getElementById(targetImgId);
            if (inputElement.files && inputElement.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = "block";
                }
                reader.readAsDataURL(inputElement.files[0]);
            } else {
                previewImg.src = "";
                previewImg.style.display = "none";
            }
        }

        // RESET ALL ADMIN PREVIEWS ON CLOSING/SAVING
        function clearAllAdminPreviews() {
            document.getElementById('iconPreview').style.display = "none";
            document.getElementById('screenPreview1').style.display = "none";
            document.getElementById('screenPreview2').style.display = "none";
            document.getElementById('screenPreview3').style.display = "none";
            document.getElementById('screenPreview4').style.display = "none";
        }

        function toggleDrawer(open) {
            const drawer = document.getElementById('navDrawer');
            const overlay = document.getElementById('drawerOverlay');
            if(open) {
                overlay.style.display = "block";
                requestAnimationFrame(() => drawer.classList.add('open'));
            } else {
                drawer.classList.remove('open');
                setTimeout(() => overlay.style.display = "none", 250);
            }
        }

        function saveUserAccount() {
            const name = document.getElementById('accName').value.trim();
            const company = document.getElementById('accCompany').value.trim() || "Independent Publisher";
            const email = document.getElementById('accEmail').value.trim();
            if(!name || !email) return;

            localStorage.setItem('jplayzProfile', JSON.stringify({name, company, email}));
            closeModal('accountModal');
            toggleDrawer(false);
            loadUserSessionProfile();
        }

        function loadUserSessionProfile() {
            let session = localStorage.getItem('jplayzProfile');
            if(session) {
                let user = JSON.parse(session);
                document.getElementById('profileNameString').innerText = user.name;
                document.getElementById('profileCompanyString').innerText = user.company;
                document.getElementById('profileEmailString').innerText = user.email;
                document.getElementById('avatarLetter').innerText = user.name.substring(0,1).toUpperCase();
                document.getElementById('loginTriggerBtn').innerText = "Switch Profile";
            }
        }

        function getActiveUserCompany() {
            let session = localStorage.getItem('jplayzProfile');
            if(session) {
                let user = JSON.parse(session);
                return user.company || "Unknown Studio";
            }
            return "Unknown Studio";
        }

        function getStoreData() {
            let data = localStorage.getItem('jplayzStoreDB');
            return data ? JSON.parse(data) : [];
        }

        function renderAppsList(filteredArray = null) {
            const container = document.getElementById('appsListContainer');
            container.innerHTML = "";
            let source = filteredArray || getStoreData();

            if(!filteredArray) {
                source = source.filter(item => item.tab === currentActiveTab);
                if(selectedCategoryFilter !== "all") {
                    source = source.filter(item => item.category === selectedCategoryFilter);
                }
            }

            if(source.length === 0) {
                container.innerHTML = `<div style="text-align:center;color:var(--text-sub);margin-top:60px; font-size:13px;"><p>No items found.</p></div>`;
                return;
            }

            source.forEach(app => {
                let avg = "5.0";
                let count = 0;
                if(app.reviewsList && app.reviewsList.length > 0) {
                    let sum = app.reviewsList.reduce((acc, r) => acc + r.stars, 0);
                    avg = (sum / app.reviewsList.length).toFixed(1);
                    count = app.reviewsList.length;
                }

                const div = document.createElement('div');
                div.className = 'app-row';
                div.onclick = () => showAppDetailsPage(app);
                div.innerHTML = `
                    <img src="${app.icon || 'https://via.placeholder.com/60/131724/fff?text=App'}" class="app-icon" loading="lazy">
                    <div class="app-details">
                        <p class="app-title">${app.name}</p>
                        <p class="app-meta" style="color:var(--accent-blue); font-weight:600; font-size:11px; margin:2px 0;">By ${app.company || 'Unknown Studio'}</p>
                        <p class="app-meta">${app.category} • ⭐ ${avg} (${count})</p>
                        <p style="margin:0; font-size:12px; color:var(--text-sub); font-weight:600;">${app.size}</p>
                    </div>
                `;
                container.appendChild(div);
            });
        }

        function resetToHomeFeed() {
            selectedCategoryFilter = "all";
            document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
            document.getElementById('pillsContainer').firstElementChild.classList.add('active');
            document.getElementById('searchInput').value = "";
            
            document.getElementById('searchWrapperBox').style.display = "block";
            document.getElementById('logoContainerId').style.display = "flex";
            document.getElementById('headerRightMenu').style.display = "block";
            document.getElementById('pillsContainer').style.display = "flex";
            document.getElementById('bottomNavigationDock').style.display = "flex";
            document.getElementById('backToFeedActionBtn').style.display = "none";
            document.getElementById('sectionMainTitle').innerText = `Available ${currentActiveTab}`;

            renderAppsList();
        }

        function showAppDetailsPage(app) {
            currentTargetAppItem = app;
            const viewScreen = document.getElementById('appDetailsView');
            viewScreen.style.display = "flex";
            requestAnimationFrame(() => viewScreen.classList.add('active'));
            
            document.getElementById('detIcon').src = app.icon || 'https://via.placeholder.com/60/131724/fff?text=App';
            document.getElementById('detTitle').innerText = app.name;
            document.getElementById('detCompany').innerText = app.company || "Unknown Studio";
            document.getElementById('detSize').innerText = `Size: ${app.size}`;
            document.getElementById('detDesc').innerText = app.desc;

            updateDetailViewRatingAndReviews(app);

            const carousel = document.getElementById('detMediaCarousel');
            carousel.innerHTML = "";
            if(app.media && app.media.length > 0) {
                carousel.style.display = "flex";
                app.media.forEach(base64Data => {
                    if(!base64Data) return;
                    const imgNode = document.createElement('img');
                    imgNode.className = 'media-item';
                    imgNode.src = base64Data;
                    carousel.appendChild(imgNode);
                });
            } else {
                carousel.style.display = "none";
            }
        }

        function updateDetailViewRatingAndReviews(app) {
            let avg = "5.0";
            let total = 0;
            if(app.reviewsList && app.reviewsList.length > 0) {
                let sum = app.reviewsList.reduce((acc, r) => acc + r.stars, 0);
                avg = (sum / app.reviewsList.length).toFixed(1);
                total = app.reviewsList.length;
            }
            document.getElementById('detRatingBadge').innerText = `⭐ ${avg} (${total} reviews)`;

            const listComments = document.getElementById('commentsLayoutContainer');
            listComments.innerHTML = "";
            if(app.reviewsList && app.reviewsList.length > 0) {
                app.reviewsList.forEach(rev => {
                    const block = document.createElement('div');
                    block.className = 'review-log-card';
                    block.innerHTML = `
                        <div class="review-log-stars">${"★".repeat(rev.stars)}${"☆".repeat(5 - rev.stars)}</div>
                        <p class="review-log-text">${rev.comment}</p>
                    `;
                    listComments.appendChild(block);
                });
            } else {
                listComments.innerHTML = `<p style="font-size:12px; color:var(--text-sub); margin:0;">No written reviews posted yet.</p>`;
            }
        }

        function filterByPublisherCompany(companyName) {
            closeAllScreens();
            
            document.getElementById('searchWrapperBox').style.display = "none";
            document.getElementById('logoContainerId').style.display = "none";
            document.getElementById('headerRightMenu').style.display = "none";
            document.getElementById('pillsContainer').style.display = "none";
            document.getElementById('bottomNavigationDock').style.display = "none";
            
            document.getElementById('backToFeedActionBtn').style.display = "block";
            document.getElementById('sectionMainTitle').innerText = `${companyName}`;
            
            const matches = getStoreData().filter(item => (item.company || "").toLowerCase() === companyName.toLowerCase());
            renderAppsList(matches);
        }

        function assignStarValue(val) {
            selectedReviewStarScore = val;
            document.querySelectorAll('.interactive-star').forEach(star => {
                let sVal = parseInt(star.getAttribute('data-value'));
                if(sVal <= val) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        }

        function submitStarReviewPayload() {
            if(!currentTargetAppItem) return;
            const textMsg = document.getElementById('reviewText').value.trim();

            let db = getStoreData();
            let index = db.findIndex(item => item.id === currentTargetAppItem.id);
            
            if(index !== -1) {
                if(!db[index].reviewsList) db[index].reviewsList = [];
                db[index].reviewsList.push({
                    stars: selectedReviewStarScore,
                    comment: textMsg || "User left no text response comment."
                });
                localStorage.setItem('jplayzStoreDB', JSON.stringify(db));
                currentTargetAppItem = db[index];
                updateDetailViewRatingAndReviews(db[index]);
            }

            document.getElementById('reviewText').value = "";
            assignStarValue(5);
            closeModal('reviewModal');
            renderAppsList();
        }

        function directRedirectToTargetLink() {
            if (currentTargetAppItem && currentTargetAppItem.url) {
                window.location.href = currentTargetAppItem.url;
            } else {
                alert("No link bound.");
            }
        }

        function closeAllScreens() { 
            const viewScreen = document.getElementById('appDetailsView');
            viewScreen.classList.remove('active');
            setTimeout(() => viewScreen.style.display = "none", 250);
        }
        
        function openModal(id) { document.getElementById(id).style.display = 'flex'; }
        function closeModal(id) { 
            document.getElementById(id).style.display = 'none'; 
            if(id === 'uploadModal') clearAllAdminPreviews();
        }

        function switchMainTab(tabName, element) {
            currentActiveTab = tabName;
            document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
            element.classList.add('active');
            resetToHomeFeed();
        }

        function searchApps() {
            const query = document.getElementById('searchInput').value.toLowerCase().trim();
            const sourceDb = getStoreData();
            if(query === "") {
                renderAppsList();
                return;
            }
            const matched = sourceDb.filter(item => {
                return item.tab === currentActiveTab && item.name.toLowerCase().includes(query);
            });
            renderAppsList(matched);
        }

        function filterCategory(cat, element) {
            selectedCategoryFilter = cat;
            document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
            element.classList.add('active');
            renderAppsList();
        }

        function triggerAdminPanel() { toggleDrawer(false); openModal('passModal'); }

        function verifyGateKey() {
            if(document.getElementById('gateKey').value === "Japneetsinghop123") {
                closeModal('passModal');
                document.getElementById('gateKey').value = "";
                const activeC = getActiveUserCompany();
                document.getElementById('adminAutoCompanyFlag').innerText = `ℹ️ Studio Tag: "${activeC}" will bind automatically.`;
                renderAdminManageDeleteList();
                openModal('uploadModal');
            }
        }

        function renderAdminManageDeleteList() {
            const listContainer = document.getElementById('adminManageListContainer');
            listContainer.innerHTML = "";
            let db = getStoreData();
            if(db.length === 0) {
                listContainer.innerHTML = `<p style="font-size:12px; color:var(--text-sub); margin:0;">Database is blank.</p>`;
                return;
            }
            db.forEach(item => {
                const row = document.createElement('div');
                row.className = "manage-item-row";
                row.innerHTML = `
                    <span><strong>${item.name}</strong> (${item.tab})</span>
                    <button class="delete-icon-btn" onclick="executeDatabaseItemDeletion(${item.id})">Delete</button>
                `;
                listContainer.appendChild(row);
            });
        }

        function executeDatabaseItemDeletion(targetId) {
            if(!confirm("Delete this item?")) return;
            let db = getStoreData();
            db = db.filter(item => item.id !== targetId);
            localStorage.setItem('jplayzStoreDB', JSON.stringify(db));
            renderAdminManageDeleteList();
            renderAppsList();
        }

        function convertFileToBase64(file) {
            return new Promise((resolve) => {
                if(!file) resolve("");
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = () => resolve(reader.result);
            });
        }

        async function processAndSavePackage() {
            const name = document.getElementById('newAppName').value.trim();
             const size = document.getElementById('newAppSize').value.trim() || "50 MB";
            const url = document.getElementById('newAppUrl').value.trim();
            const desc = document.getElementById('newAppDesc').value.trim();
            const tab = document.getElementById('newAppTab').value;

            if(!name || !desc) return;

            const thumbnailFile = document.getElementById('newAppIconFile').files[0];
            const mFile1 = document.getElementById('mediaFile1').files[0];
            const mFile2 = document.getElementById('mediaFile2').files[0];
            const mFile3 = document.getElementById('mediaFile3').files[0];
            const mFile4 = document.getElementById('mediaFile4').files[0];

            const iconBase64 = thumbnailFile ? await convertFileToBase64(thumbnailFile) : "";
            const b64_1 = mFile1 ? await convertFileToBase64(mFile1) : "";
            const b64_2 = mFile2 ? await convertFileToBase64(mFile2) : "";
            const b64_3 = mFile3 ? await convertFileToBase64(mFile3) : "";
            const b64_4 = mFile4 ? await convertFileToBase64(mFile4) : "";

            let text = desc.toLowerCase();
            let calculatedCategory = "Action";
            if(text.includes("adventure") || text.includes("quest")) calculatedCategory = "Adventure";
            if(text.includes("racing") || text.includes("car")) calculatedCategory = "Racing";
            if(text.includes("puzzle") || text.includes("mind")) calculatedCategory = "Puzzle";

            const appObj = {
                id: Date.now(),
                name, size, url, desc, tab,
                category: calculatedCategory,
                company: getActiveUserCompany(),
                icon: iconBase64,
                media: [b64_1, b64_2, b64_3, b64_4].filter(data => data !== ""),
                reviewsList: []
            };

            let db = getStoreData();
            db.unshift(appObj);
            localStorage.setItem('jplayzStoreDB', JSON.stringify(db));

            // Reset Inputs & Previews
            document.getElementById('newAppName').value = "";
            document.getElementById('newAppIconFile').value = "";
            document.getElementById('newAppSize').value = "";
            document.getElementById('newAppUrl').value = "";
            document.getElementById('newAppDesc').value = "";
            document.getElementById('mediaFile1').value = "";
            document.getElementById('mediaFile2').value = "";
            document.getElementById('mediaFile3').value = "";
            document.getElementById('mediaFile4').value = "";
            
            clearAllAdminPreviews();
            closeModal('uploadModal');
            renderAppsList();
        }

        window.onload = function() {
            loadUserSessionProfile();
            renderAppsList();
            assignStarValue(5);
        };
    </script>
</body>
</html>