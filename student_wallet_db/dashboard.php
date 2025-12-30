<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$user = current_user();
if ($user) {
    $role = $user['role_name'] ?? '';
    if ($role === 'Admin') redirect('/tesla_factory/admin/dashboard.php');
    if ($role === 'Supervisor') redirect('/tesla_factory/supervisor/dashboard.php');
    if ($role === 'Engineer') redirect('/tesla_factory/engineer/dashboard.php');
    if ($role === 'Technician') redirect('/tesla_factory/technician/dashboard.php');
}

$title = 'Tesla Gigafactory | OS';
require __DIR__ . '/includes/header.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    /* --- CRITICAL LAYOUT RESET --- */
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        overflow-x: hidden;
    }
    main {
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
    }

    /* --- THEME VARIABLES --- */
    :root {
        --tesla-red: #cc0000;
        --text-main: #171a20;
        --text-light: #5c5e62;
        --bg-light: #ffffff;
        --bg-off-white: #f4f4f4;
        --glass-bg: rgba(255, 255, 255, 0.9);
    }

    body {
        font-family: 'Inter', sans-serif;
        color: var(--text-main);
        background: var(--bg-light);
    }

    h1, h2, h3, h4, h5 { font-weight: 700; letter-spacing: -0.5px; }

    /* --- ANIMATIONS --- */
    @keyframes blink { 50% { opacity: 0; } }
    @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
    @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(46, 204, 113, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(46, 204, 113, 0); } 100% { box-shadow: 0 0 0 0 rgba(46, 204, 113, 0); } }
    @keyframes kenBurns { 0% { transform: scale(1); } 100% { transform: scale(1.1); } }

    /* --- HERO SECTION --- */
    .hero-section {
        height: 100vh;
        width: 100%;
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .hero-bg {
        position: absolute;
        inset: 0;
        background: url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1920&auto=format&fit=crop') center center/cover;
        animation: kenBurns 20s infinite alternate;
        z-index: 1;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, #ffffff 10%, rgba(255,255,255,0.95) 45%, rgba(255,255,255,0.2) 100%);
        z-index: 2;
    }

    .hero-content {
        position: relative;
        z-index: 10;
        width: 100%;
    }

    /* Fixed Typewriter Cursor */
    .cursor {
        display: inline-block;
        width: 3px;
        height: 1em;
        background-color: var(--tesla-red);
        animation: blink 1s infinite;
        vertical-align: text-bottom;
        margin-left: 5px;
    }

    /* --- GLASS MONITOR --- */
    .glass-monitor {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.8);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        animation: float 6s ease-in-out infinite;
    }

    .live-dot {
        width: 10px; height: 10px;
        background: #2ecc71;
        border-radius: 50%;
        display: inline-block;
        animation: pulse 2s infinite;
    }

    /* --- CONTENT SECTIONS --- */
    .section-padding { padding: 100px 0; }
    
    .feature-card {
        padding: 2.5rem;
        border: 1px solid #eee;
        border-radius: 12px;
        background: #fff;
        height: 100%;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        border-color: var(--tesla-red);
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 4px; height: 100%;
        background: var(--tesla-red);
        opacity: 0;
        transition: 0.3s;
    }
    
    .feature-card:hover::before { opacity: 1; }

    /* User Story Cards */
    .story-card {
        background: #fff;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: 100%;
    }

    .story-quote {
        font-size: 1.1rem;
        font-style: italic;
        color: var(--text-main);
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }

    .story-role {
        font-size: 0.85rem;
        color: var(--text-light);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .user-avatar {
        width: 50px; height: 50px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 15px;
    }

    /* --- PARALLAX SECTION --- */
    .parallax-section {
        background: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1920&auto=format&fit=crop') fixed center center/cover;
        padding: 150px 0;
        position: relative;
    }

    /* --- BUTTONS --- */
    .btn-tesla {
        background: #171a20;
        color: #fff;
        padding: 14px 32px;
        border-radius: 4px;
        text-transform: uppercase;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        transition: 0.3s;
    }
    .btn-tesla:hover { background: var(--tesla-red); transform: translateY(-2px); color: #fff; }
    
    .btn-outline {
        border: 2px solid #171a20;
        color: #171a20;
        padding: 12px 32px;
        border-radius: 4px;
        text-transform: uppercase;
        font-size: 0.85rem;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-outline:hover { background: #171a20; color: #fff; }

    .brand-logo {
        position: absolute;
        top: 30px; left: 50px; z-index: 100;
        font-weight: 900; font-size: 1.4rem; 
        color: var(--text-main); text-decoration: none;
        letter-spacing: 1px;
    }
</style>

<main>
    <a href="#" class="brand-logo">TESLA <span style="color:var(--tesla-red)">OS</span></a>

    <section class="hero-section">
        <div class="hero-bg"></div>
        <div class="hero-overlay"></div>
        
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
                    <div class="d-inline-flex align-items-center border px-3 py-1 rounded-pill mb-4 bg-white shadow-sm">
                        <span class="live-dot me-2" style="width:8px; height:8px;"></span>
                        <small class="fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">System Online • v4.0.2</small>
                    </div>
                    
                    <h1 class="display-3 mb-2" style="min-height: 80px;">
                        <span id="typewriter-text"></span><span class="cursor"></span>
                    </h1>
                    
                    <h1 class="display-3 mb-4 fw-bold text-secondary" style="opacity: 0.5;">Infinite Scale.</h1>
                    
                    <p class="lead text-light mb-5" style="max-width: 520px; line-height: 1.6;">
                        The central nervous system for the Gigafactory. Orchestrating 10,000+ robots, managing global supply chains, and visualizing production data with zero latency.
                    </p>
                    
                    <div class="d-flex gap-3">
                        <a href="/tesla_factory/login.php" class="btn btn-tesla">Enter Workspace</a>
                        <a href="/tesla_factory/register.php" class="btn btn-outline">Request Access</a>
                    </div>
                </div>

                <div class="col-lg-5 offset-lg-1 d-none d-lg-block">
                    <div class="glass-monitor">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                            <h6 class="m-0 fw-bold small text-uppercase ls-1">Live Telemetry</h6>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success">CONNECTED</span>
                        </div>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-6">
                                <small class="text-muted d-block mb-1">Production Velocity</small>
                                <h3 class="fw-bold m-0">420 <span class="fs-6 text-muted">/hr</span></h3>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block mb-1">Active Nodes</small>
                                <h3 class="fw-bold m-0">12,450</h3>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small text-muted mb-1">
                                <span>Robotic Uptime</span>
                                <span>99.98%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-dark" style="width: 99.9%"></div>
                            </div>
                        </div>

                        <div class="mb-0">
                            <div class="d-flex justify-content-between small text-muted mb-1">
                                <span>Network Latency</span>
                                <span>12ms</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-danger" style="width: 15%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="position-absolute bottom-0 start-50 translate-middle-x pb-4 z-3">
            <p class="small text-muted mb-1 text-center text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 2px;">Scroll to Explore</p>
            <i class="bi bi-chevron-down text-dark h4 d-block text-center" style="animation: float 2s infinite"></i>
        </div>
    </section>

    <section class="py-5 bg-light border-bottom">
        <div class="container py-5 text-center">
            <div class="row justify-content-center" data-aos="fade-up">
                <div class="col-lg-9">
                    <h3 class="display-6 fw-bold mb-3">Accelerating the World's Transition.</h3>
                    <p class="lead text-secondary">
                        Manufacturing is the hardest problem on Earth. This OS is the tool we use to solve it. It connects the physical factory floor with digital intelligence.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container">
            <div class="row mb-5" data-aos="fade-up">
                <div class="col-lg-6">
                    <h2 class="display-6 fw-bold">System Architecture</h2>
                    <p class="text-muted">Three layers of manufacturing intelligence.</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <i class="bi bi-cpu h1 text-dark mb-4 d-block"></i>
                        <h4 class="mb-3">Edge Computing</h4>
                        <p class="text-secondary mb-4">
                            Processing power is distributed to the edge. Robots make decisions in microseconds without waiting for cloud confirmation.
                        </p>
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-2"><i class="bi bi-check2 text-danger me-2"></i> Sub-millisecond response</li>
                            <li><i class="bi bi-check2 text-danger me-2"></i> Local redundancy</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <i class="bi bi-fingerprint h1 text-dark mb-4 d-block"></i>
                        <h4 class="mb-3">Zero Trust Security</h4>
                        <p class="text-secondary mb-4">
                            Every interaction is verified. From biometric engineer login to encrypted schematic transmission, your intellectual property is secure.
                        </p>
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-2"><i class="bi bi-check2 text-danger me-2"></i> RBAC Protocols</li>
                            <li><i class="bi bi-check2 text-danger me-2"></i> End-to-End Encryption</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <i class="bi bi-graph-up-arrow h1 text-dark mb-4 d-block"></i>
                        <h4 class="mb-3">Predictive AI</h4>
                        <p class="text-secondary mb-4">
                            Machine learning algorithms analyze vibration and heat signatures to schedule maintenance before a breakdown occurs.
                        </p>
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-2"><i class="bi bi-check2 text-danger me-2"></i> 95% Failure Prediction</li>
                            <li><i class="bi bi-check2 text-danger me-2"></i> Auto-scheduling</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-2 order-lg-1" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1000&auto=format&fit=crop" class="img-fluid rounded-4 shadow-lg" alt="Factory Floor">
                </div>
                <div class="col-lg-5 offset-lg-1 order-1 order-lg-2 mb-5 mb-lg-0" data-aos="fade-left">
                    <span class="text-uppercase text-danger fw-bold small ls-1">Workflow Optimization</span>
                    <h2 class="display-5 fw-bold mb-4 mt-2">Seamless Integration</h2>
                    <p class="text-secondary lead mb-4">
                        The OS connects the physical factory floor with digital management in a continuous loop.
                    </p>
                    
                    <div class="d-flex mb-4">
                        <div class="me-3">
                            <i class="bi bi-1-circle-fill text-dark h3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Ingest Data</h5>
                            <p class="text-muted small">Sensors collect 5TB of data daily from casting machines and assembly arms.</p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-4">
                        <div class="me-3">
                            <i class="bi bi-2-circle-fill text-dark h3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Analyze & Adapt</h5>
                            <p class="text-muted small">AI adjusts assembly line speed dynamically based on supply chain input.</p>
                        </div>
                    </div>
                    
                    <div class="d-flex">
                        <div class="me-3">
                            <i class="bi bi-3-circle-fill text-dark h3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Execute</h5>
                            <p class="text-muted small">Instructions sent to AGVs (Automated Guided Vehicles) instantly.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12" data-aos="fade-up">
                    <h2 class="display-6 fw-bold">Voices from the Line</h2>
                    <p class="text-muted">How Gigafactory OS empowers our team.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="story-card">
                        <i class="bi bi-quote display-1 text-light position-absolute top-0 start-0 ms-3 opacity-25"></i>
                        <p class="story-quote position-relative">
                            "The predictive maintenance module is a game changer. We prevented a major casting downtime last week because the OS flagged a vibration anomaly 12 hours early."
                        </p>
                        <div class="d-flex align-items-center mt-4">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop" class="user-avatar" alt="Engineer">
                            <div>
                                <h6 class="fw-bold mb-0">David Chen</h6>
                                <span class="story-role">Senior Automation Engineer</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="story-card">
                        <i class="bi bi-quote display-1 text-light position-absolute top-0 start-0 ms-3 opacity-25"></i>
                        <p class="story-quote position-relative">
                            "Managing shift handovers used to take an hour of paperwork. Now, the dashboard visualizes production targets instantly. It's clean, fast, and reliable."
                        </p>
                        <div class="d-flex align-items-center mt-4">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=200&auto=format&fit=crop" class="user-avatar" alt="Supervisor">
                            <div>
                                <h6 class="fw-bold mb-0">Sarah Jenkins</h6>
                                <span class="story-role">Production Supervisor</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="story-card">
                        <i class="bi bi-quote display-1 text-light position-absolute top-0 start-0 ms-3 opacity-25"></i>
                        <p class="story-quote position-relative">
                            "The Zero Trust security implementation is seamless. I can access schematics on the floor securely without jumping through hoops. It just works."
                        </p>
                        <div class="d-flex align-items-center mt-4">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop" class="user-avatar" alt="Technician">
                            <div>
                                <h6 class="fw-bold mb-0">Marcus Thorne</h6>
                                <span class="story-role">Lead Technician</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="parallax-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6" data-aos="zoom-in">
                    <div class="text-center p-5 text-white" style="background: rgba(0,0,0,0.6); backdrop-filter: blur(15px); border-radius: 20px; border: 1px solid rgba(255,255,255,0.1);">
                        <i class="bi bi-globe2 display-4 mb-3 d-block text-info"></i>
                        <h2 class="fw-bold">Global Synchronization</h2>
                        <p class="opacity-75 mb-4">
                            Real-time data replication across Gigafactories in Shanghai, Berlin, Texas, and Fremont. One unified organism.
                        </p>
                        <div class="row text-center border-top border-secondary pt-4">
                            <div class="col-4">
                                <h4 class="fw-bold mb-0">4</h4>
                                <small class="text-white-50">Continents</small>
                            </div>
                            <div class="col-4">
                                <h4 class="fw-bold mb-0">24/7</h4>
                                <small class="text-white-50">Uptime</small>
                            </div>
                            <div class="col-4">
                                <h4 class="fw-bold mb-0">ISO</h4>
                                <small class="text-white-50">Certified</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-light py-5">
        <div class="container text-center">
            <div class="mb-4">
                <h3 class="fw-bold mb-3">Ready to optimize?</h3>
                <p class="text-muted">Join the revolution in manufacturing.</p>
                <a href="/tesla_factory/login.php" class="btn btn-tesla px-5">Access Dashboard</a>
            </div>
            <hr class="my-5 opacity-25">
            <p class="text-muted small mb-0">&copy; <?php echo date('Y'); ?> Tesla, Inc. All rights reserved.</p>
            <p class="text-muted small">Internal Use Only. Unauthorized access is prohibited.</p>
        </div>
    </footer>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize Animation
    AOS.init({
        once: true,
        duration: 800,
        offset: 120
    });

    // JavaScript Typewriter Effect (Reliable)
    const textToType = "Total Control.";
    const typeWriterElement = document.getElementById("typewriter-text");
    let i = 0;

    function typeWriter() {
        if (i < textToType.length) {
            typeWriterElement.innerHTML += textToType.charAt(i);
            i++;
            setTimeout(typeWriter, 100); // Speed of typing (ms)
        }
    }

    // Start typing when page loads
    window.onload = typeWriter;
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>