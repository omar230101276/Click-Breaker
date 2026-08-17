<?php
session_start();
include "./assets/components/login-arc.php";

if(isset($_COOKIE['logindata']) && $_COOKIE['logindata'] == $key['token'] && $key['expired'] == "no"){
    if(!isset($_SESSION['IAm-logined'])){
        $_SESSION['IAm-logined'] = 'yes';
    }
}
elseif(isset($_SESSION['IAm-logined'])){
    $client_token = generate_token();
    setcookie("logindata", $client_token, time() + (86400 * 30), "/");
    change_token($client_token);
}
else {
    header('location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Click Breaker — Control Center v2.0</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="./assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg-dark: #080c14;
            --card-bg: rgba(15, 22, 36, 0.85);
            --card-border: rgba(255, 255, 255, 0.08);
            --accent-cyan: #06b6d4;
            --accent-blue: #3b82f6;
            --accent-green: #10b981;
            --accent-purple: #8b5cf6;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            background-color: var(--bg-dark);
            background-image: 
                radial-gradient(at 10% 10%, rgba(6, 182, 212, 0.12) 0px, transparent 40%),
                radial-gradient(at 90% 90%, rgba(139, 92, 246, 0.1) 0px, transparent 40%);
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            padding-bottom: 2.5rem;
        }

        .navbar-cb {
            background: rgba(11, 16, 26, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--card-border);
            padding: 0.85rem 1.75rem;
            margin-bottom: 2rem;
        }

        .navbar-brand-cb {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 700;
            font-size: 1.35rem;
            color: #fff;
            text-decoration: none;
        }

        .navbar-brand-cb .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #fff;
            box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
        }

        .status-badge {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: #34d399;
            border-radius: 50%;
            box-shadow: 0 0 8px #34d399;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(52, 211, 153, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
        }

        .cb-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .cb-card-header {
            padding: 1.1rem 1.5rem;
            background: rgba(255, 255, 255, 0.02);
            border-bottom: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cb-card-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #fff;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .cb-card-body {
            padding: 1.25rem;
            flex: 1;
        }

        .metric-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .metric-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .metric-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
            line-height: 1;
        }

        .metric-label {
            font-size: 0.78rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 0.25rem;
        }

        .terminal-box {
            background-color: #05080e !important;
            color: #38bdf8 !important;
            font-family: 'JetBrains Mono', monospace !important;
            font-size: 0.85rem !important;
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-radius: 10px !important;
            padding: 1rem !important;
            resize: none !important;
        }

        .btn-action {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.6rem 1rem;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: none;
        }

        .btn-listen-active {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
        }

        .btn-download {
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #6ee7b7;
        }

        .btn-clear {
            background: rgba(245, 158, 11, 0.2);
            border: 1px solid rgba(245, 158, 11, 0.4);
            color: #fcd34d;
        }

        .template-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            padding: 1rem;
            transition: all 0.3s ease;
        }

        .template-card:hover {
            border-color: rgba(6, 182, 212, 0.3);
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.05);
        }

        .input-link-cb {
            background: rgba(10, 15, 26, 0.7) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #94a3b8 !important;
            font-size: 0.85rem !important;
            border-radius: 8px 0 0 8px !important;
        }

        .btn-copy-cb {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue)) !important;
            border: none !important;
            color: #fff !important;
            border-radius: 0 8px 8px 0 !important;
            padding: 0.4rem 0.85rem !important;
        }
    </style>
</head>

<body id="ourbody" onload="check_new_version()">

<nav class="navbar-cb">
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <a class="navbar-brand-cb" href="#">
            <div class="brand-icon">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <span>Click Breaker <small style="font-size: 0.7rem; color: var(--accent-cyan);">v2.0</small></span>
        </a>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-info btn-sm rounded-pill px-3" onclick="copy_api_jwt()">
                <i class="fa-solid fa-key me-1"></i> Copy API JWT Token
            </button>
            <div class="status-badge">
                <span class="pulse-dot"></span>
                System Active
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">

    <!-- Overview Metric Widgets -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="metric-box">
                <div class="metric-icon" style="background: rgba(6, 182, 212, 0.15); color: #06b6d4;">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div>
                    <div class="metric-value" id="val-total-captures">40</div>
                    <div class="metric-label">Total Captures</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="metric-box">
                <div class="metric-icon" style="background: rgba(139, 92, 246, 0.15); color: #8b5cf6;">
                    <i class="fa-solid fa-cubes"></i>
                </div>
                <div>
                    <div class="metric-value" id="val-active-modules">6</div>
                    <div class="metric-label">Modules & Plugins</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="metric-box">
                <div class="metric-icon" style="background: rgba(16, 185, 129, 0.15); color: #10b981;">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <div class="metric-value">Active</div>
                    <div class="metric-label">Webhook Engine</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="metric-box">
                <div class="metric-icon" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <div class="metric-value">HMAC-256</div>
                    <div class="metric-label">Security Protocol</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-5 col-md-12">
            <div class="cb-card">
                <div class="cb-card-header">
                    <h5 class="cb-card-title"><i class="fa-solid fa-chart-pie text-cyan"></i> Telemetry Breakdown</h5>
                    <span class="badge bg-dark text-muted">Category Stats</span>
                </div>
                <div class="cb-card-body d-flex align-items-center justify-content-center">
                    <div style="width: 250px; height: 250px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7 col-md-12">
            <div class="cb-card">
                <div class="cb-card-header">
                    <h5 class="cb-card-title"><i class="fa-solid fa-chart-area text-purple"></i> Capture Activity Timeline</h5>
                    <span class="badge bg-dark text-muted">Hourly Hits</span>
                </div>
                <div class="cb-card-body">
                    <canvas id="timelineChart" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Operations & Telemetry Links -->
    <div class="row g-4">
        <div class="col-lg-6 col-md-12">
            <div class="cb-card">
                <div class="cb-card-header">
                    <h5 class="cb-card-title">
                        <i class="fa-solid fa-link text-info"></i> Telemetry & Endpoint Modules
                    </h5>
                    <span class="badge bg-dark text-muted">Payload Modules</span>
                </div>
                <div class="cb-card-body">
                    <div id="links" class="row g-3">
                        <!-- Populated dynamically -->
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-md-12">
            <div class="cb-card">
                <div class="cb-card-header">
                    <h5 class="cb-card-title">
                        <i class="fa-solid fa-terminal text-warning"></i> Real-time Telemetry Logs
                    </h5>
                    <span class="badge bg-success bg-opacity-20 text-success">Live Stream</span>
                </div>
                <div class="cb-card-body d-flex flex-column">
                    <textarea class="form-control terminal-box w-100 mb-3" placeholder="Waiting for telemetry data..." id="result" rows="14" readonly></textarea>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                        <button class="btn btn-action btn-listen-active flex-fill" id="btn-listen" data-state="running">
                            <i class="fa-solid fa-satellite-dish"></i> <span>Listener Active &bull; Press to Pause</span>
                        </button>
                        <button class="btn btn-action btn-download" id="btn-download" onclick="saveTextAsFile(result.value, 'telemetry_log.txt')">
                            <i class="fa-solid fa-download"></i> Download Logs
                        </button>
                        <button class="btn btn-action btn-clear" id="btn-clear">
                            <i class="fa-solid fa-trash-can"></i> Clear
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./assets/js/jquery.min.js"></script>
<script src="./assets/js/script.js"></script>
<script src="./assets/js/sweetalert2.min.js"></script>
<script src="./assets/js/growl-notification.min.js"></script>
</body>
</html>