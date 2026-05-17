<?php
session_start();
$logged_in = isset($_SESSION['user_id']);
$user_nama = $_SESSION['user_nama'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Kelompok REM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Rajdhani:wght@400;600;700&family=Orbitron:wght@700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        #login-page { position:fixed;inset:0;background:#050505;z-index:9000;display:flex;align-items:center;justify-content:center;overflow:hidden; }
        #login-page.hide { animation:fadeOutLogin 0.6s ease forwards; }
        @keyframes fadeOutLogin { 0%{opacity:1;transform:scale(1)} 100%{opacity:0;transform:scale(1.05);pointer-events:none} }
        #login-page::before { content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(183,75,75,0.05) 1px,transparent 1px),linear-gradient(90deg,rgba(183,75,75,0.05) 1px,transparent 1px);background-size:40px 40px;pointer-events:none; }
        #login-page::after { content:'';position:absolute;inset:0;background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,0.03) 2px,rgba(0,0,0,0.03) 4px);pointer-events:none; }
        .lp-particles{position:absolute;inset:0;pointer-events:none}
        .lp-particle{position:absolute;background:#b74b4b;border-radius:50%;opacity:0;animation:lpFloat linear infinite}
        @keyframes lpFloat{0%{transform:translateY(100vh);opacity:0}10%{opacity:.6}90%{opacity:.3}100%{transform:translateY(-10vh) translateX(40px);opacity:0}}
        .lp-wrap{position:relative;z-index:10;width:100%;max-width:460px;padding:2rem}
        .lp-terminal-top{background:#1a1a1a;border:1px solid rgba(183,75,75,0.3);border-bottom:none;padding:1rem 1.5rem;display:flex;align-items:center;gap:8px;border-radius:8px 8px 0 0}
        .lp-dot{width:10px;height:10px;border-radius:50%}
        .lp-dot-r{background:#ff5f57}.lp-dot-y{background:#febc2e}.lp-dot-g{background:#28c840}
        .lp-terminal-title{font-family:'Share Tech Mono',monospace;font-size:1.1rem;color:#666;margin-left:8px}
        .lp-card{background:#0d0d0d;border:1px solid rgba(183,75,75,0.25);border-radius:0 0 8px 8px;padding:4rem 3.5rem;position:relative;overflow:hidden}
        .lp-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,#b74b4b,transparent);animation:lpScanTop 3s infinite}
        @keyframes lpScanTop{0%,100%{opacity:.3}50%{opacity:1}}
        .lp-logo{text-align:center;margin-bottom:3rem}
        .lp-logo-text{font-family:'Orbitron',sans-serif;font-size:3rem;font-weight:900;color:#b74b4b;letter-spacing:.3rem;display:block}
        .lp-divider{width:60px;height:1px;background:#b74b4b;margin:1.5rem auto;opacity:.5}
        .lp-logo-sub{font-family:'Share Tech Mono',monospace;font-size:1rem;color:#666;letter-spacing:.2rem}
        .lp-boot{font-family:'Share Tech Mono',monospace;font-size:1rem;color:#666;text-align:center;margin-bottom:3rem;line-height:1.8}
        .lp-ok{color:#28c840}
        .lp-group{margin-bottom:2rem;position:relative}
        .lp-label{font-family:'Share Tech Mono',monospace;font-size:1rem;color:#b74b4b;letter-spacing:.15rem;display:block;margin-bottom:8px}
        .lp-input-wrap{position:relative;display:flex;align-items:center}
        .lp-icon{position:absolute;left:1.4rem;color:#666;font-size:1.4rem;transition:color .3s;z-index:1}
        .lp-input-wrap:focus-within .lp-icon{color:#b74b4b}
        .lp-input{width:100%;background:#111;border:1px solid rgba(183,75,75,0.2);color:#e8e8e8;font-family:'Share Tech Mono',monospace;font-size:1.3rem;padding:1.3rem 4rem;outline:none;transition:border-color .3s,box-shadow .3s;border-radius:2px}
        .lp-input:focus{border-color:#b74b4b;box-shadow:0 0 0 3px rgba(183,75,75,0.1)}
        .lp-toggle{position:absolute;right:1.4rem;color:#666;font-size:1.4rem;cursor:pointer;background:none;border:none;outline:none;transition:color .3s;z-index:1}
        .lp-toggle:hover{color:#b74b4b}
        .lp-err{font-family:'Share Tech Mono',monospace;font-size:1rem;color:#ff5f57;margin-top:6px;display:none;padding-left:4px}
        .lp-err.show{display:block;animation:lpShake .3s ease}
        @keyframes lpShake{0%,100%{transform:translateX(0)}25%{transform:translateX(-4px)}75%{transform:translateX(4px)}}
        .lp-btn{width:100%;padding:1.4rem;background:#b74b4b;color:white;font-family:'Share Tech Mono',monospace;font-size:1.4rem;letter-spacing:.2rem;border:none;cursor:pointer;clip-path:polygon(8px 0%,100% 0%,calc(100% - 8px) 100%,0% 100%);transition:background .3s,transform .2s;margin-top:1rem;position:relative;overflow:hidden}
        .lp-btn:hover{background:#d45a5a;transform:translateY(-1px)}
        .lp-btn.loading{pointer-events:none;opacity:.8}
        .lp-btn .lp-btn-text{transition:opacity .2s}
        .lp-btn .lp-loader{display:none;position:absolute;inset:0;align-items:center;justify-content:center;gap:6px}
        .lp-btn.loading .lp-btn-text{opacity:0}
        .lp-btn.loading .lp-loader{display:flex}
        .lp-ld{width:6px;height:6px;background:white;border-radius:50%;animation:lpBounce .6s infinite alternate}
        .lp-ld:nth-child(2){animation-delay:.2s}.lp-ld:nth-child(3){animation-delay:.4s}
        @keyframes lpBounce{from{transform:translateY(0);opacity:.4}to{transform:translateY(-6px);opacity:1}}
        .lp-hint{font-family:'Share Tech Mono',monospace;font-size:1rem;color:#666;text-align:center;margin-top:2.5rem;line-height:1.8}
        .lp-hint span{color:#b74b4b}
        .lp-success{position:fixed;inset:0;background:#050505;z-index:9100;display:none;flex-direction:column;align-items:center;justify-content:center;gap:2rem}
        .lp-success.show{display:flex;animation:lpFadeIn .3s ease}
        @keyframes lpFadeIn{from{opacity:0}to{opacity:1}}
        .lp-success-icon{font-size:5rem;color:#28c840;animation:lpPopIn .4s cubic-bezier(.175,.885,.32,1.275)}
        @keyframes lpPopIn{from{transform:scale(0);opacity:0}to{transform:scale(1);opacity:1}}
        .lp-success-text{font-family:'Share Tech Mono',monospace;font-size:1.4rem;color:#28c840;letter-spacing:.2rem;text-align:center}
        .lp-success-bar{width:200px;height:2px;background:#1a1a1a;border-radius:2px;overflow:hidden}
        .lp-success-bar-fill{height:100%;background:#28c840;width:0;transition:width 1.5s linear}
        #main-web{display:none}
        #main-web.show{display:block}
        /* User info badge di navbar */
        .user-badge{font-family:'Share Tech Mono',monospace;font-size:1.1rem;color:#666;display:flex;align-items:center;gap:8px}
        .user-badge span{color:#b74b4b}
    </style>
</head>
<body>

<!-- LOGIN PAGE -->
<div id="login-page">
    <div class="lp-particles" id="lpParticles"></div>
    <div class="lp-success" id="lpSuccess">
        <div class="lp-success-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div class="lp-success-text" id="lpSuccessMsg">> ACCESS GRANTED</div>
        <div class="lp-success-bar"><div class="lp-success-bar-fill" id="lpSuccessBar"></div></div>
    </div>
    <div class="lp-wrap">
        <div class="lp-terminal-top">
            <div class="lp-dot lp-dot-r"></div>
            <div class="lp-dot lp-dot-y"></div>
            <div class="lp-dot lp-dot-g"></div>
            <span class="lp-terminal-title">auth_system.exe — team_rem@bsi:~$</span>
        </div>
        <div class="lp-card">
            <div class="lp-logo">
                <span class="lp-logo-text">TEAM REM</span>
                <div class="lp-divider"></div>
                <span class="lp-logo-sub">MISSION CONTROL  ACCESS PORTAL</span>
            </div>
            <div class="lp-boot">
                <span class="lp-ok">[OK]</span> System initialized<br>
                <span class="lp-ok">[OK]</span> Firebase + PHP connected<br>
                > Masukkan kredensial untuk melanjutkan_
            </div>
            <div class="lp-group">
                <label class="lp-label"> EMAIL_ADDRESS</label>
                <div class="lp-input-wrap">
                    <i class="fa-solid fa-envelope lp-icon"></i>
                    <input type="email" class="lp-input" id="lpEmail" placeholder="nama@email.com" autocomplete="off">
                </div>
                <div class="lp-err" id="lpEmailErr">⚠ Format email tidak valid</div>
            </div>
            <div class="lp-group">
                <label class="lp-label"> PASSWORD</label>
                <div class="lp-input-wrap">
                    <i class="fa-solid fa-lock lp-icon"></i>
                    <input type="password" class="lp-input" id="lpPass" placeholder="••••••••">
                    <button class="lp-toggle" onclick="lpTogglePass()" type="button">
                        <i class="fa-solid fa-eye" id="lpEyeIcon"></i>
                    </button>
                </div>
                <div class="lp-err" id="lpPassErr">⚠ Password minimal 6 karakter</div>
            </div>
            <div class="lp-err" id="lpAuthErr" style="text-align:center;font-size:1.1rem;"></div>
            <button class="lp-btn" id="lpBtn" onclick="lpHandleLogin()">
                <span class="lp-btn-text">MASUK LOGIN</span>
                <div class="lp-loader"><div class="lp-ld"></div><div class="lp-ld"></div><div class="lp-ld"></div></div>
            </button>
            <div class="lp-hint">Web Kelompok <span>REM</span><br>Universitas Bina Sarana Informatika</div>
        </div>
    </div>
</div>

<!-- MAIN WEB -->
<div id="main-web" data-loggedin="<?php echo $logged_in ? '1' : '0'; ?>">

    <div class="cursor" id="cursor"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <header>
        <a href="#home" class="logo">Team<span> <span style="color:var(--red)">REM</span></span></a>
        <nav id="navbar">
            <a href="#home" class="active">Home</a>
            <a href="#about">About</a>
            <a href="#members">Members</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </nav>
        <div style="display:flex;align-items:center;gap:1.5rem;">
            <?php if($logged_in): ?>
            <span class="user-badge"><i class="fa-solid fa-user"></i> <span id="navUserName"><?= htmlspecialchars($user_nama) ?></span></span>
            <a href="admin.php" style="font-family:'Share Tech Mono',monospace;font-size:1.1rem;color:#b74b4b;text-decoration:none;">
                <i class="fa-solid fa-shield-halved"></i> Admin
            </a>
            <a href="logout.php" style="font-family:'Share Tech Mono',monospace;font-size:1.1rem;padding:0.8rem 1.6rem;background:#b74b4b;color:white;text-decoration:none;border-radius:2px;">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
            <?php endif; ?>
        </div>
        <div class="hamburger" id="hamburger" onclick="toggleMenu()">
            <span></span><span></span><span></span>
        </div>
    </header>

    <section class="home" id="home">
        <div class="terminal-bar"><span class="t1"></span><span class="t2"></span><span class="t3"></span></div>
        <div class="home-pre">> INITIALIZING TEAM PROFILE...</div>
        <h1>KELOMPOK<br><span class="red">REM</span></h1>
        <p class="home-tagline">Mahasiswa Informatika — Universitas Bina Sarana Informatika<span class="blink">_</span></p>
        <div class="home-stats">
            <div class="stat"><div class="stat-num counter" data-target="3">3</div><div class="stat-label">ANGGOTA</div></div>
            <div class="stat"><div class="stat-num counter" data-target="1">1</div><div class="stat-label">PROJECT</div></div>
            <div class="stat"><div class="stat-num counter" data-target="2">2</div><div class="stat-label">SEMESTER</div></div>
        </div>
        <div class="home-btns">
            <a href="#members" class="btn-primary">VIEW TEAM</a>
            <a href="#projects" class="btn-outline">OUR PROJECTS</a>
        </div>
        <div class="scroll-indicator"><div class="scroll-line"></div><span>SCROLL DOWN</span></div>
    </section>

    <section id="about">
        <div class="section-label">01 — ABOUT</div>
        <h2 class="section-title">TENTANG <span>KAMI</span></h2>
        <div class="about-grid reveal">
            <div class="about-text">
                <p>Kami adalah kelompok mahasiswa <span>Informatika</span> dari Universitas Bina Sarana Informatika yang bersemangat dalam dunia teknologi dan pengembangan web.</p>
                <p>Bersama-sama kami belajar, bereksperimen, dan membangun project yang <span>meaningful</span> — dari tugas kuliah hingga karya yang bisa dibanggakan.</p>
                <div class="mission-box"><p>"Bukan sekadar mengerjakan tugas — kami membangun sesuatu yang bisa dikenang."</p></div>
                <div style="margin-top:4rem;">
                    <div class="section-label" style="margin-bottom:2rem;">TIMELINE</div>
                    <div class="timeline">
                        <div class="tl-item"><div class="tl-dot"></div><div class="tl-date">2025 — SEKARANG</div><div class="tl-title">Aktif Kuliah</div><div class="tl-desc">Menjalani perkuliahan di BSI.</div></div>
                        <div class="tl-item"><div class="tl-dot"></div><div class="tl-date">2025</div><div class="tl-title">Kelompok Terbentuk</div><div class="tl-desc">Tim ini terbentuk untuk mengerjakan tugas-tugas kuliah bersama.</div></div>
                    </div>
                </div>
            </div>
            <div>
                <div class="counter-grid">
                    <div class="counter-card"><div class="counter-num counter" data-target="3">3</div><div class="counter-desc">ANGGOTA AKTIF</div></div>
                    <div class="counter-card"><div class="counter-num counter" data-target="1">1</div><div class="counter-desc">PROJECT SELESAI</div></div>
                    <div class="counter-card"><div class="counter-num counter" data-target="100">100</div><div class="counter-desc">COMMIT GIT</div></div>
                    <div class="counter-card"><div class="counter-num counter" data-target="7">7</div><div class="counter-desc">MATA KULIAH</div></div>
                </div>
            </div>
        </div>
    </section>

    <section id="members">
        <div class="section-label">02 — MEMBERS</div>
        <h2 class="section-title">ANGGOTA <span>Kelompok</span></h2>
        <div class="members-grid reveal">
            <div class="member-card"><div class="card-inner"><div class="card-front"><div class="member-img-wrap"><img src="Matthias.jpeg" alt="Matthias" onerror="this.src='https://via.placeholder.com/400x300/111111/b74b4b?text=MEMBER+01'" style="object-position:center top;"><div class="member-img-overlay"></div><div class="member-id">ID 001</div></div><div class="card-front-info"><div class="member-role">TEAM LEADER</div><div class="member-name">Matthias Jethro</div><div class="member-nim">NIM: 15250693</div></div></div><div class="card-back"><div class="back-name">Matthias Jethro</div><div class="back-skills"><span class="skill-tag">HTML</span><span class="skill-tag">CSS</span><span class="skill-tag">JavaScript</span></div><p class="back-bio">Suka Membaca buku dan Gym</p></div></div></div>
            <div class="member-card"><div class="card-inner"><div class="card-front"><div class="member-img-wrap"><img src="Rasyad.jpeg" alt="Rasyad" onerror="this.src='https://via.placeholder.com/400x300/111111/b74b4b?text=MEMBER+02'" style="object-position:center top;"><div class="member-img-overlay"></div><div class="member-id">ID 002</div></div><div class="card-front-info"><div class="member-role">FRONTEND DEV</div><div class="member-name">Syafiq Rasyad Dhiyaulrahman</div><div class="member-nim">NIM: 15250572</div></div></div><div class="card-back"><div class="back-name">Syafiq Rasyad Dhiyaulrahman</div><div class="back-skills"><span class="skill-tag">HTML</span><span class="skill-tag">CSS</span><span class="skill-tag">JavaScript</span></div><p class="back-bio">Suka Bermain badminton dan membaca buku.</p></div></div></div>
            <div class="member-card"><div class="card-inner"><div class="card-front"><div class="member-img-wrap"><img src="Erlangga.jpeg" alt="Erlangga" onerror="this.src='https://via.placeholder.com/400x300/111111/b74b4b?text=MEMBER+03'" style="object-position:center top;"><div class="member-img-overlay"></div><div class="member-id">ID 003</div></div><div class="card-front-info"><div class="member-role">BACKEND DEV</div><div class="member-name">Erlangga</div><div class="member-nim">NIM: 15250654</div></div></div><div class="card-back"><div class="back-name">Erlangga</div><div class="back-skills"><span class="skill-tag">Python</span><span class="skill-tag">HTML</span><span class="skill-tag">JavaScript</span></div><p class="back-bio">Suka Bermain Badminton.</p></div></div></div>
        </div>
    </section>

    <section id="skills">
        <div class="section-label">03 — SKILLS</div>
        <h2 class="section-title">KEMAMPUAN <span>TIM</span></h2>
        <div class="skills-layout reveal">
            <div class="skills-col">
                <h3>FRONTEND_SKILLS</h3>
                <div class="skill-item"><div class="skill-header"><span class="skill-name">HTML & CSS</span><span class="skill-pct">90%</span></div><div class="skill-track"><div class="skill-fill" data-w="90"></div></div></div>
                <div class="skill-item"><div class="skill-header"><span class="skill-name">JavaScript</span><span class="skill-pct">50%</span></div><div class="skill-track"><div class="skill-fill" data-w="50"></div></div></div>
                <div class="skill-item"><div class="skill-header"><span class="skill-name">UI/UX Design</span><span class="skill-pct">50%</span></div><div class="skill-track"><div class="skill-fill" data-w="50"></div></div></div>
            </div>
            <div class="skills-col">
                <h3>BACKEND_SKILLS</h3>
                <div class="skill-item"><div class="skill-header"><span class="skill-name">Python</span><span class="skill-pct">80%</span></div><div class="skill-track"><div class="skill-fill" data-w="80"></div></div></div>
                <div class="skill-item"><div class="skill-header"><span class="skill-name">PHP</span><span class="skill-pct">30%</span></div><div class="skill-track"><div class="skill-fill" data-w="30"></div></div></div>
                <div class="skill-item"><div class="skill-header"><span class="skill-name">MySQL</span><span class="skill-pct">30%</span></div><div class="skill-track"><div class="skill-fill" data-w="30"></div></div></div>
                <div class="skill-item"><div class="skill-header"><span class="skill-name">Git & GitHub</span><span class="skill-pct">80%</span></div><div class="skill-track"><div class="skill-fill" data-w="80"></div></div></div>
            </div>
        </div>
    </section>

    <section id="projects">
        <div class="section-label">04 — PROJECTS</div>
        <h2 class="section-title">PROJECT <span>KAMI</span></h2>
        <div class="projects-grid reveal">
            <div class="proj-card"><div class="proj-num">PROJECT 001</div><div class="proj-title">Web Portofolio Kelompok</div><p class="proj-desc">Website portofolio tim dengan tema Mission Control, dark mode, animasi glitch, dan card flip anggota.</p><div class="proj-tags"><span class="proj-tag">HTML</span><span class="proj-tag">CSS</span><span class="proj-tag">JavaScript</span></div><a href="#" class="proj-link">VIEW PROJECT <i class="fa-solid fa-arrow-right"></i></a></div>
        </div>
    </section>

    <section id="contact">
        <div class="section-label">05 — CONTACT</div>
        <h2 class="section-title">HUBUNGI <span>KAMI</span></h2>
        <div class="contact-layout reveal">
            <div class="contact-info">
                <p>> Punya pertanyaan atau mau kolaborasi? Jangan ragu untuk menghubungi kami!</p>
                <div class="contact-links">
                    <a href="https://github.com/syafiqrasyad1606-ops" target="_blank" class="contact-link"><i class="fa-brands fa-github"></i><div><div class="contact-link-text">GitHub</div><div class="contact-link-sub">github.com/syafiqrasyad1606-ops</div></div></a>
                    <a href="https://instagram.com/syafiqrsyd" target="_blank" class="contact-link"><i class="fa-brands fa-instagram"></i><div><div class="contact-link-text">Instagram</div><div class="contact-link-sub">@syafiqrsyd</div></div></a>
                    <a href="https://linkedin.com/in/syafiq-rasyad" target="_blank" class="contact-link"><i class="fa-brands fa-linkedin"></i><div><div class="contact-link-text">LinkedIn</div><div class="contact-link-sub">linkedin.com/in/syafiq-rasyad</div></div></a>
                </div>
            </div>
            <div class="contact-form">
                <div class="form-group"><label>NAMA_LENGKAP</label><input type="text" placeholder="Masukkan nama kamu..."></div>
                <div class="form-group"><label>EMAIL_ADDRESS</label><input type="email" placeholder="nama@email.com"></div>
                <div class="form-group"><label>PESAN</label><textarea placeholder="Tulis pesanmu di sini..."></textarea></div>
                <a href="#" class="btn-primary" style="text-align:center">KIRIM PESAN</a>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 <span>Kelompok REM</span> Universitas Bina Sarana Informatika</p>
    </footer>

</div>

<!-- FIREBASE SDK -->
<script type="module">
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";

const firebaseConfig = {
    apiKey: "AIzaSyCMEHT_H47yPMnPfzgCC0e8yG2ewB9gp7E",
    authDomain: "web-kelompok-rem.firebaseapp.com",
    projectId: "web-kelompok-rem",
    storageBucket: "web-kelompok-rem.firebasestorage.app",
    messagingSenderId: "906714474766",
    appId: "1:906714474766:web:6ad4249bb72f0e08580f5f",
    measurementId: "G-WM34NPB4E3"
};

const app  = initializeApp(firebaseConfig);
const auth = getAuth(app);

// Expose ke window agar bisa dipakai script biasa
window._firebaseAuth = auth;
window._firebaseLogin = signInWithEmailAndPassword;
console.log("Firebase + PHP Ready!");
</script>

<script>
/* ============================================================
   PARTICLES
============================================================ */
const lpParticles = document.getElementById('lpParticles');
for (let i = 0; i < 20; i++) {
    const p = document.createElement('div');
    p.className = 'lp-particle';
    p.style.left = Math.random() * 100 + 'vw';
    p.style.animationDuration = (Math.random() * 8 + 6) + 's';
    p.style.animationDelay    = (Math.random() * 8) + 's';
    const size = (Math.random() * 3 + 1) + 'px';
    p.style.width = p.style.height = size;
    lpParticles.appendChild(p);
}

/* ============================================================
   TOGGLE PASSWORD
============================================================ */
function lpTogglePass() {
    const input = document.getElementById('lpPass');
    const icon  = document.getElementById('lpEyeIcon');
    if (input.type === 'password') { input.type = 'text'; icon.className = 'fa-solid fa-eye-slash'; }
    else                           { input.type = 'password'; icon.className = 'fa-solid fa-eye'; }
}

/* ============================================================
   LOGIN — Firebase + simpan ke PHP/MySQL
============================================================ */
async function lpHandleLogin() {
    const email    = document.getElementById('lpEmail').value.trim();
    const pass     = document.getElementById('lpPass').value;
    const emailErr = document.getElementById('lpEmailErr');
    const passErr  = document.getElementById('lpPassErr');
    const authErr  = document.getElementById('lpAuthErr');
    const btn      = document.getElementById('lpBtn');

    // Reset error
    emailErr.classList.remove('show');
    passErr.classList.remove('show');
    authErr.style.display = 'none';
    authErr.textContent = '';

    // Validasi
    let valid = true;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRegex.test(email)) { emailErr.classList.add('show'); valid = false; }
    if (pass.length < 6)                   { passErr.classList.add('show');  valid = false; }
    if (!valid) return;

    btn.classList.add('loading');

    try {
        // Step 1 — Login via Firebase
        const userCredential = await window._firebaseLogin(window._firebaseAuth, email, pass);
        const fbUser = userCredential.user;

        // Step 2 — Simpan/update data ke MySQL via PHP
        const form = new FormData();
        form.append('email', fbUser.email);
        form.append('nama',  fbUser.displayName || fbUser.email.split('@')[0]);
        form.append('uid',   fbUser.uid);

        const res  = await fetch('save_user.php', { method: 'POST', body: form });
        const data = await res.json();

        if (data.status === 'success') {
            // Update nama di navbar langsung
            const navName = document.getElementById('navUserName');
            if (navName) navName.textContent = data.nama;

            // Tampilkan success
            showSuccess('Selamat datang, ' + data.nama + '!');
        } else {
            // Firebase OK tapi MySQL gagal — tetap lanjut
            showSuccess('Login berhasil!');
        }

    } catch (error) {
        btn.classList.remove('loading');
        let msg = '⚠ Email atau password salah';
        if (error.code === 'auth/user-not-found')   msg = '⚠ Email belum terdaftar di Firebase';
        if (error.code === 'auth/wrong-password')    msg = '⚠ Password salah';
        if (error.code === 'auth/invalid-credential') msg = '⚠ Email atau password salah';
        if (error.code === 'auth/network-request-failed') msg = '⚠ Gagal terhubung ke internet';
        authErr.textContent = msg;
        authErr.style.display = 'block';
    }
}

function showSuccess(msg) {
    document.getElementById('lpSuccessMsg').textContent = '> ' + msg;
    const overlay = document.getElementById('lpSuccess');
    overlay.classList.add('show');
    setTimeout(() => { document.getElementById('lpSuccessBar').style.width = '100%'; }, 100);
    setTimeout(() => {
        // Reload — PHP session sudah tersimpan, langsung masuk main web
        window.location.reload();
    }, 1800);
}

// Enter key
document.addEventListener('keydown', e => {
    if (e.key === 'Enter' && document.getElementById('login-page').style.display !== 'none') {
        lpHandleLogin();
    }
});

/* ============================================================
   AUTO-SKIP LOGIN jika PHP session sudah ada
============================================================ */
const alreadyLoggedIn = document.getElementById('main-web').dataset.loggedin === '1';
if (alreadyLoggedIn) {
    document.getElementById('login-page').style.display = 'none';
    document.getElementById('main-web').classList.add('show');
    initMainWeb();
}

/* ============================================================
   MAIN WEB INIT
============================================================ */
function initMainWeb() {
    const cursor = document.getElementById('cursor');
    const ring   = document.getElementById('cursorRing');
    document.addEventListener('mousemove', e => {
        cursor.style.left = e.clientX + 'px';
        cursor.style.top  = e.clientY + 'px';
        setTimeout(() => { ring.style.left = e.clientX + 'px'; ring.style.top = e.clientY + 'px'; }, 80);
    });

    window.toggleMenu = function() { document.getElementById('navbar').classList.toggle('open'); };
    document.querySelectorAll('nav a').forEach(a => {
        a.addEventListener('click', () => document.getElementById('navbar').classList.remove('open'));
    });

    function animateCounters(els) {
        els.forEach(el => {
            const target = +el.dataset.target, step = target / (1500/16);
            let cur = 0;
            const t = setInterval(() => {
                cur += step;
                if (cur >= target) { el.textContent = target; clearInterval(t); }
                else el.textContent = Math.floor(cur);
            }, 16);
        });
    }

    function animateBars() {
        document.querySelectorAll('.skill-fill').forEach(el => { el.style.width = el.dataset.w + '%'; });
    }

    const revealObs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

    let cA = false;
    const cObs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting && !cA) { cA = true; animateCounters(document.querySelectorAll('.counter')); } });
    }, { threshold: 0.3 });
    const ab = document.getElementById('about');
    if (ab) cObs.observe(ab);

    let bA = false;
    const bObs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting && !bA) { bA = true; animateBars(); } });
    }, { threshold: 0.2 });
    const sk = document.getElementById('skills');
    if (sk) bObs.observe(sk);

    const sections = document.querySelectorAll('section');
    const navLinks = document.querySelectorAll('nav a');
    window.addEventListener('scroll', () => {
        let cur = '';
        sections.forEach(s => { if (window.scrollY >= s.offsetTop - 200) cur = s.id; });
        navLinks.forEach(a => {
            a.classList.remove('active');
            if (a.getAttribute('href') === '#' + cur) a.classList.add('active');
        });
    });
}
</script>
</body>
</html>
