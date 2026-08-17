<?php
session_start();
include "config.php";
include "./assets/components/login-arc.php";

if(isset($_COOKIE['logindata']) && $_COOKIE['logindata'] == $key['token'] && $key['expired'] == "no"){
    $_SESSION['IAm-logined'] = 'yes';
	header("location: panel.php");
    exit;
}
elseif(isset($_SESSION['IAm-logined'])){
	header('location: panel.php');
	exit;
}
else{ 
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Click Breaker — Secure Login</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
	<style>
		:root {
			--bg-dark: #090d16;
			--card-bg: rgba(18, 24, 38, 0.75);
			--border-color: rgba(255, 255, 255, 0.08);
			--accent-cyan: #06b6d4;
			--accent-blue: #3b82f6;
			--accent-glow: rgba(6, 182, 212, 0.35);
			--text-main: #f8fafc;
			--text-muted: #94a3b8;
		}

		* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
			font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
		}

		body {
			background: var(--bg-dark);
			background-image: 
				radial-gradient(at 0% 0%, rgba(6, 182, 212, 0.15) 0px, transparent 50%),
				radial-gradient(at 100% 100%, rgba(59, 130, 246, 0.12) 0px, transparent 50%);
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			color: var(--text-main);
			padding: 1.5rem;
		}

		.login-card {
			background: var(--card-bg);
			backdrop-filter: blur(16px);
			-webkit-backdrop-filter: blur(16px);
			border: 1px solid var(--border-color);
			border-radius: 20px;
			padding: 2.5rem;
			width: 100%;
			max-width: 420px;
			box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 30px var(--accent-glow);
			animation: fadeIn 0.6s ease-out;
		}

		@keyframes fadeIn {
			from { opacity: 0; transform: translateY(20px); }
			to { opacity: 1; transform: translateY(0); }
		}

		.brand-header {
			text-align: center;
			margin-bottom: 2rem;
		}

		.brand-logo {
			width: 56px;
			height: 56px;
			background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
			border-radius: 16px;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 1.5rem;
			color: #fff;
			margin-bottom: 1rem;
			box-shadow: 0 10px 20px rgba(6, 182, 212, 0.3);
		}

		.brand-title {
			font-size: 1.65rem;
			font-weight: 700;
			letter-spacing: -0.5px;
			background: linear-gradient(135deg, #ffffff, #94a3b8);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
		}

		.brand-subtitle {
			font-size: 0.875rem;
			color: var(--text-muted);
			margin-top: 0.35rem;
		}

		.form-group {
			margin-bottom: 1.25rem;
			position: relative;
		}

		.form-label {
			display: block;
			font-size: 0.8rem;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 0.5px;
			color: var(--text-muted);
			margin-bottom: 0.5rem;
		}

		.input-wrapper {
			position: relative;
		}

		.input-icon {
			position: absolute;
			left: 1rem;
			top: 50%;
			transform: translateY(-50%);
			color: #64748b;
			font-size: 1rem;
			transition: color 0.3s;
		}

		.form-input {
			width: 100%;
			background: rgba(15, 23, 42, 0.6);
			border: 1px solid rgba(255, 255, 255, 0.1);
			border-radius: 12px;
			padding: 0.85rem 1rem 0.85rem 2.75rem;
			color: #fff;
			font-size: 0.95rem;
			outline: none;
			transition: all 0.3s ease;
		}

		.form-input:focus {
			border-color: var(--accent-cyan);
			box-shadow: 0 0 15px rgba(6, 182, 212, 0.25);
		}

		.form-input:focus + .input-icon {
			color: var(--accent-cyan);
		}

		.btn-login {
			width: 100%;
			background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue));
			border: none;
			border-radius: 12px;
			padding: 0.9rem;
			color: #fff;
			font-weight: 600;
			font-size: 1rem;
			cursor: pointer;
			transition: all 0.3s ease;
			box-shadow: 0 8px 20px rgba(6, 182, 212, 0.3);
			margin-top: 0.5rem;
		}

		.btn-login:hover {
			transform: translateY(-2px);
			box-shadow: 0 12px 25px rgba(6, 182, 212, 0.45);
		}

		.btn-login:active {
			transform: translateY(0);
		}

		.alert-error {
			background: rgba(239, 68, 68, 0.1);
			border: 1px solid rgba(239, 68, 68, 0.3);
			color: #fca5a5;
			padding: 0.75rem 1rem;
			border-radius: 10px;
			font-size: 0.875rem;
			margin-top: 1rem;
			display: flex;
			align-items: center;
			gap: 0.5rem;
		}

		.footer-text {
			text-align: center;
			margin-top: 1.75rem;
			font-size: 0.75rem;
			color: #475569;
		}
	</style>
</head>
<body>

  <div class="login-card">
	<div class="brand-header">
		<div class="brand-logo">
			<i class="fa-solid fa-bolt"></i>
		</div>
		<h1 class="brand-title">Click Breaker</h1>
		<p class="brand-subtitle">Telemetry & Security Control Center</p>
	</div>

	<form action="" method="POST">       
	  <div class="form-group">
		<label class="form-label">Username</label>
		<div class="input-wrapper">
			<input type="text" class="form-input" name="username" placeholder="Enter username" required autofocus>
			<i class="fa-solid fa-user input-icon"></i>
		</div>
	  </div>

	  <div class="form-group">
		<label class="form-label">Password</label>
		<div class="input-wrapper">
			<input type="password" class="form-input" name="password" placeholder="Enter password" required>
			<i class="fa-solid fa-lock input-icon"></i>
		</div>
	  </div>

	  <button class="btn-login" type="submit">
		<i class="fa-solid fa-right-to-bracket" style="margin-right: 8px;"></i> Authenticate
	  </button> 

	  <?php
		if($_SERVER['REQUEST_METHOD'] == 'POST'){
			if(isset($_POST['username']) && isset($_POST['password'])){
				$username = $_POST['username'];
				$password = $_POST['password'];

				if(isset($CONFIG[$username]) && $CONFIG[$username]['password'] == $password){
					$_SESSION['IAm-logined'] = $username;
					echo '<script>location.href="panel.php"</script>';
				} else {
					echo '<div class="alert-error"><i class="fa-solid fa-triangle-exclamation"></i> Invalid username or password!</div>';
				}
			}
		}
	  ?>
	</form>

	<div class="footer-text">
		Click Breaker Platform &bull; v1.0.0
	</div>
  </div>

</body>
</html>
<?php
}
?>