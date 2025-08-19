<?php
include '../db.php';
include '../functions.php';

require_login();

// Semak hanya admin boleh masuk
if ($_SESSION['role'] !== 'admin') {
    header("Location: user_dashboard.php");
    exit();
}

// Query untuk statistik
// 1. Kiraan ikut status
$statusResult = $conn->query("SELECT status, COUNT(*) as count FROM bookings GROUP BY status");
$statusData = [];
$statusLabels = [];
while($row = $statusResult->fetch_assoc()) {
    $statusLabels[] = $row['status'];
    $statusData[] = $row['count'];
}

// 2. Kiraan jamuan
$jamuanResult = $conn->query("SELECT jamuan, COUNT(*) as count FROM bookings GROUP BY jamuan");
$jamuanLabels = [];
$jamuanData = [];
while($row = $jamuanResult->fetch_assoc()) {
    $jamuanLabels[] = $row['jamuan'];
    $jamuanData[] = $row['count'];
}

// 3. Kiraan program
$programResult = $conn->query("SELECT program_name, COUNT(*) as count FROM bookings GROUP BY program_name ORDER BY count DESC LIMIT 5");
$programLabels = [];
$programData = [];
while($row = $programResult->fetch_assoc()) {
    $programLabels[] = $row['program_name'];
    $programData[] = $row['count'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>📊 Statistik Tempahan</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; margin:0; padding:0; }
    .navbar { background-color: #333; overflow: hidden; }
    .navbar a { float: left; display: block; color: white; padding: 14px 20px; text-decoration: none; }
    .navbar a:hover { background-color: #575757; }
    .navbar a.right { float: right; }
    .container { padding: 30px; max-width: 1100px; margin: 30px auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    h2 { text-align:center; }
    .charts { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px; }
    canvas { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
  </style>
</head>
<body>

<div class="navbar">
  <a href="admin_dashboard.php">🏠 Dashboard</a>
  <a href="admin_stats.php">📊 Statistik</a>
  <a href="manage_bookings.php">📂 Urus Tempahan</a>
  <a href="../logout.php" class="right">🚪 Logout</a>
</div>

<div class="container">
  <h2>📊 Analisis Tempahan</h2>
  <div class="charts">
    <div>
      <h3>Status Tempahan</h3>
      <canvas id="statusChart"></canvas>
    </div>
    <div>
      <h3>Jamuan</h3>
      <canvas id="jamuanChart"></canvas>
    </div>
    <div>
      <h3>Top 5 Program</h3>
      <canvas id="programChart"></canvas>
    </div>
  </div>
</div>

<script>
  // Status Chart
  new Chart(document.getElementById("statusChart"), {
    type: 'pie',
    data: {
      labels: <?= json_encode($statusLabels) ?>,
      datasets: [{
        data: <?= json_encode($statusData) ?>,
        backgroundColor: ['#4caf50','#ff9800','#f44336']
      }]
    }
  });

  // Jamuan Chart
  new Chart(document.getElementById("jamuanChart"), {
    type: 'doughnut',
    data: {
      labels: <?= json_encode($jamuanLabels) ?>,
      datasets: [{
        data: <?= json_encode($jamuanData) ?>,
        backgroundColor: ['#2196f3','#9c27b0']
      }]
    }
  });

  // Program Chart
  new Chart(document.getElementById("programChart"), {
    type: 'bar',
    data: {
      labels: <?= json_encode($programLabels) ?>,
      datasets: [{
        label: "Bilangan Tempahan",
        data: <?= json_encode($programData) ?>,
        backgroundColor: '#ff5722'
      }]
    },
    options: { indexAxis: 'y' }
  });
</script>

</body>
</html>
