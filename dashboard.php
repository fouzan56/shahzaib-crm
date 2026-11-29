<?php
session_start();
if (!isset($_SESSION["staff"])) { header("Location: index.php"); exit; }
$staff = $_SESSION["staff"];
$role = $staff["role"];
$canManage = in_array($role, ["Administrator","Service Manager","Service Advisor"]);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>AutoCare CRM · Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body class="app-page">
<aside class="sidebar" id="sidebar">
  <a class="brand" href="#"><span class="brand-mark">A</span><span>autocare<span class="brand-dot">.</span></span></a>
  <div class="workspace"><span class="workspace-icon">✦</span><span>Downtown Workshop<small>MAIN BRANCH</small></span><span class="chevron">⌄</span></div>
  <div class="nav-label">WORKSPACE</div>
  <nav class="nav">
    <a class="nav-item active" href="#overview" data-view="overview"><span>▦</span> Overview</a>
    <a class="nav-item" href="#appointments" data-view="appointments"><span>◷</span> Appointments <i>8</i></a>
    <a class="nav-item" href="#customers" data-view="customers"><span>♙</span> Customers</a>
    <a class="nav-item" href="#vehicles" data-view="vehicles"><span>▱</span> Vehicles</a>
    <a class="nav-item" href="#jobs" data-view="jobs"><span>⚙</span> Service jobs</a>
    <a class="nav-item" href="#invoices" data-view="invoices"><span>▤</span> Invoices</a>
  </nav>
  <div class="nav-label management-label">MANAGEMENT</div>
  <nav class="nav"><a class="nav-item" href="#team" data-view="team"><span>♧</span> Staff & team</a><a class="nav-item" href="#reports" data-view="reports"><span>▥</span> Reports</a></nav>
  <div class="sidebar-bottom"><div class="help-card"><span>✧</span><b>Need a hand?</b><p>Visit the help center for tips and guides.</p><a href="#help">Open help center →</a></div>
    <div class="profile"><div class="avatar"><?= strtoupper(substr($staff["name"],0,1)) ?></div><div><b><?= htmlspecialchars($staff["name"]) ?></b><small><?= htmlspecialchars($role) ?></small></div><a href="logout.php" title="Sign out">↗</a></div>
  </div>
</aside>
<main class="main-area">
<header class="topbar"><button class="mobile-menu" id="mobileMenu">☰</button><div class="breadcrumb">Workspace <span>/</span> <b id="crumb">Overview</b></div><div class="top-actions"><span class="today">● &nbsp; System online</span><button class="icon-btn" title="Notifications">♧<i></i></button><div class="top-avatar"><?= strtoupper(substr($staff["name"],0,1)) ?></div></div></header>
<div class="content">
  <div class="welcome-row"><div><span class="eyebrow">SUNDAY, NOVEMBER 29, 2026</span><h1 id="pageTitle">Good afternoon, <?= htmlspecialchars(explode(" ",$staff["name"])[0]) ?> <span>✦</span></h1><p class="muted" id="pageSub">Here's what's happening at your workshop today.</p></div><button class="btn btn-primary" id="newAppointment">＋ New appointment</button></div>
  <section id="overviewView" class="view">
    <div class="stats-grid">
      <article class="stat-card"><div class="stat-top"><span>Today's appointments</span><span class="stat-icon purple">◷</span></div><strong>24</strong><div class="stat-foot"><span class="positive">↑ 12%</span> <span>vs. last week</span><div class="spark purple-spark">▂▄▃▆▄▇▅█</div></div></article>
      <article class="stat-card"><div class="stat-top"><span>Vehicles in service</span><span class="stat-icon orange">⚙</span></div><strong>12</strong><div class="stat-foot"><span class="positive">↑ 3</span> <span>since yesterday</span><div class="spark orange-spark">▃▅▄▆▃▅▇█</div></div></article>
      <article class="stat-card"><div class="stat-top"><span>Monthly revenue</span><span class="stat-icon green">↗</span></div><strong>₨ 845k</strong><div class="stat-foot"><span class="positive">↑ 8.4%</span> <span>vs. last month</span><div class="spark green-spark">▂▃▅▄▆▅▇█</div></div></article>
      <article class="stat-card"><div class="stat-top"><span>Pending invoices</span><span class="stat-icon red">▤</span></div><strong>₨ 126k</strong><div class="stat-foot"><span class="negative">↓ 2.1%</span> <span>from last week</span><div class="spark red-spark">█▆▇▄▅▃▄▂</div></div></article>
    </div>
    <div class="dashboard-grid">
      <section class="panel appointments-panel"><div class="panel-heading"><div><h3>Today's appointments</h3><p>Keep track of your workshop schedule</p></div><a href="#appointments" data-view="appointments">View all →</a></div>
        <div class="table-wrap"><table><thead><tr><th>CUSTOMER</th><th>VEHICLE</th><th>SERVICE</th><th>TIME</th><th>STATUS</th></tr></thead><tbody>
          <tr><td><div class="customer-cell"><span class="mini-avatar a1">MA</span><span><b>Mohammad Ali</b><small>AC-1024</small></span></div></td><td>Toyota Corolla<small>LEA-4821</small></td><td>Oil change</td><td>09:00 AM</td><td><span class="status status-green">Completed</span></td></tr>
          <tr><td><div class="customer-cell"><span class="mini-avatar a2">SK</span><span><b>Sana Khalid</b><small>AC-1025</small></span></div></td><td>Honda Civic<small>ABC-2024</small></td><td>Full service</td><td>10:30 AM</td><td><span class="status status-blue">In progress</span></td></tr>
          <tr><td><div class="customer-cell"><span class="mini-avatar a3">OR</span><span><b>Omar Raza</b><small>AC-1026</small></span></div></td><td>Suzuki Swift<small>ICT-7712</small></td><td>Brake inspection</td><td>11:45 AM</td><td><span class="status status-yellow">Waiting</span></td></tr>
          <tr><td><div class="customer-cell"><span class="mini-avatar a4">ZF</span><span><b>Zara Faisal</b><small>AC-1027</small></span></div></td><td>Kia Sportage<small>LEA-1190</small></td><td>Engine diagnostics</td><td>01:00 PM</td><td><span class="status status-blue">In progress</span></td></tr>
          <tr><td><div class="customer-cell"><span class="mini-avatar a5">HA</span><span><b>Hamza Ahmed</b><small>AC-1028</small></span></div></td><td>Hyundai Tucson<small>ISB-3310</small></td><td>Tyre replacement</td><td>02:30 PM</td><td><span class="status status-gray">Upcoming</span></td></tr>
        </tbody></table></div>
      </section>
      <section class="panel workload-panel"><div class="panel-heading"><div><h3>Workshop workload</h3><p>Live job status overview</p></div><span class="more">•••</span></div>
        <div class="donut-wrap"><div class="donut"><div><b>32</b><small>Total jobs</small></div></div></div>
        <div class="legend"><div><i class="dot dot-blue"></i> In progress <b>12</b></div><div><i class="dot dot-orange"></i> Waiting <b>8</b></div><div><i class="dot dot-green"></i> Completed <b>9</b></div><div><i class="dot dot-gray"></i> On hold <b>3</b></div></div>
      </section>
    </div>
    <div class="bottom-grid">
      <section class="panel"><div class="panel-heading"><div><h3>Revenue overview</h3><p>Monthly workshop performance</p></div><select><option>Last 7 months</option><option>This year</option></select></div><div class="chart"><div class="chart-y"><span>200k</span><span>150k</span><span>100k</span><span>50k</span><span>0</span></div><div class="chart-bars"><?php foreach ([42,58,48,76,64,86,70] as $i=>$h): ?><div class="bar-col"><div class="bar" style="height:<?= $h ?>%"></div><small><?= ["May","Jun","Jul","Aug","Sep","Oct","Nov"][$i] ?></small></div><?php endforeach; ?></div></div></section>
      <section class="panel activity-panel"><div class="panel-heading"><div><h3>Recent activity</h3><p>Latest updates from your team</p></div><a href="#activity">See all →</a></div>
        <div class="activity"><span class="activity-icon green">✓</span><div><b>Invoice #INV-2084 paid</b><p>Mohammad Ali · ₨ 18,500</p><small>12 minutes ago</small></div></div>
        <div class="activity"><span class="activity-icon blue">⚙</span><div><b>Job moved to in progress</b><p>Honda Civic · Sana Khalid</p><small>38 minutes ago</small></div></div>
        <div class="activity"><span class="activity-icon orange">＋</span><div><b>New customer registered</b><p>Hamza Ahmed · Hyundai Tucson</p><small>1 hour ago</small></div></div>
      </section>
    </div>
  </section>
  <section id="genericView" class="view hidden"><div class="panel generic-panel"><div class="panel-heading"><div><h3 id="genericTitle">Appointments</h3><p id="genericDesc">Manage your workshop records.</p></div><button class="btn btn-primary" id="genericAdd">＋ Add new</button></div><div id="genericContent"></div></div></section>
  <footer>© 2026 AutoCare CRM <span>Made for better workshop operations</span></footer>
</div></main>
<div class="toast" id="toast">Saved successfully</div>
<script>window.STAFF_ROLE = <?= json_encode($role) ?>;</script><script src="script.js"></script></body></html>