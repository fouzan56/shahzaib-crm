<?php
session_start();
if (isset($_SESSION['staff'])) { header("Location: dashboard.php"); exit; }
$users = [
  "admin" => ["password"=>"admin123", "name"=>"Ayesha Khan", "role"=>"Administrator"],
  "manager" => ["password"=>"manager123", "name"=>"Usman Malik", "role"=>"Service Manager"],
  "advisor" => ["password"=>"advisor123", "name"=>"Sara Ahmed", "role"=>"Service Advisor"],
  "tech" => ["password"=>"tech123", "name"=>"Bilal Hussain", "role"=>"Technician"],
  "cashier" => ["password"=>"cashier123", "name"=>"Hira Noor", "role"=>"Cashier"]
];
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = strtolower(trim($_POST["username"] ?? ""));
  $password = $_POST["password"] ?? "";
  if (isset($users[$username]) && hash_equals($users[$username]["password"], $password)) {
    $_SESSION["staff"] = ["username"=>$username, "name"=>$users[$username]["name"], "role"=>$users[$username]["role"]];
    header("Location: dashboard.php"); exit;
  }
  $error = "Invalid username or password. Try one of the demo accounts.";
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>AutoCare CRM · Sign in</title><link rel="stylesheet" href="style.css"></head>
<body class="login-page">
<div class="login-shell">
  <section class="login-art">
    <div class="brand brand-light"><span class="brand-mark">A</span><span>autocare<span class="brand-dot">.</span></span></div>
    <div class="art-copy"><span class="eyebrow">VEHICLE SERVICE MANAGEMENT</span><h1>Every vehicle.<br>Every customer.<br><em>One clear view.</em></h1><p>A smarter workspace for your service team.</p></div>
    <div class="art-bottom"><span>01 / SERVICE</span><span>BUILT FOR THE ROAD AHEAD</span></div>
  </section>
  <main class="login-panel">
    <div class="mobile-brand brand"><span class="brand-mark">A</span><span>autocare<span class="brand-dot">.</span></span></div>
    <div class="login-content">
      <span class="eyebrow">WELCOME BACK</span><h2>Sign in to your<br>workspace</h2><p class="muted">Use your staff account to continue.</p>
      <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post" class="login-form">
        <label>Username<input name="username" placeholder="e.g. advisor" required autocomplete="username"></label>
        <label>Password<input type="password" name="password" placeholder="Enter your password" required autocomplete="current-password"></label>
        <button class="btn btn-primary btn-full" type="submit">Sign in <span>→</span></button>
      </form>
      <div class="demo-box"><div class="demo-head"><strong>Demo staff logins</strong><span>CLICK TO FILL</span></div>
        <div class="demo-grid">
          <button type="button" data-user="admin" data-pass="admin123"><b>AK</b><span>Admin<small>admin / admin123</small></span></button>
          <button type="button" data-user="manager" data-pass="manager123"><b>UM</b><span>Manager<small>manager / manager123</small></span></button>
          <button type="button" data-user="advisor" data-pass="advisor123"><b>SA</b><span>Advisor<small>advisor / advisor123</small></span></button>
          <button type="button" data-user="tech" data-pass="tech123"><b>BH</b><span>Technician<small>tech / tech123</small></span></button>
          <button type="button" data-user="cashier" data-pass="cashier123"><b>HN</b><span>Cashier<small>cashier / cashier123</small></span></button>
        </div>
      </div>
      <p class="login-foot">AUT OCARE CRM <span>•</span> DEMO ENVIRONMENT</p>
    </div>
  </main>
</div><script src="script.js"></script></body></html>