<?php
include '../db.php';
include '../functions.php';
require_admin();

// Dapatkan filter & search dari URL
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

// Base query
$sql = "
    SELECT b.id, b.program_name, b.tarikh, b.masa_mula, b.masa_tamat, 
           b.tempat, b.urusetia, b.status, u.name 
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    WHERE 1=1
";

// Tambah syarat jika ada search
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $sql .= " AND (b.program_name LIKE '%$search%' 
              OR b.tempat LIKE '%$search%' 
              OR u.name LIKE '%$search%')";
}

// Tambah syarat jika ada filter status
if (!empty($status)) {
    $status = $conn->real_escape_string($status);
    $sql .= " AND b.status = '$status'";
}

$sql .= " ORDER BY b.tarikh ASC";
$result = $conn->query($sql);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Senarai Tempahan</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f7fa;
    margin: 0;
    padding: 0;
}
.navbar {
    background-color: #333;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}
.navbar a {
    float: left;
    display: block;
    color: white;
    text-align: center;
    padding: 14px 20px;
    text-decoration: none;
}
.navbar a:hover {
    background-color: #1abc9c;
}
.container {
    padding: 20px;
}
.filter-box {
    background: #fff;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.filter-box input, .filter-box select {
    padding: 8px;
    margin-right: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
}
.filter-box button {
    padding: 8px 15px;
    background: #1abc9c;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
}
.filter-box button:hover {
    opacity: 0.85;
}
table { 
    width: 100%; 
    border-collapse: collapse; 
    background: #fff; 
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}
th, td { 
    border-bottom: 1px solid #ddd; 
    padding: 12px; 
    text-align: left; 
}
th { 
    background: #f4f6f9; 
    font-weight: bold;
}
tr:hover {
    background-color: #f9f9f9;
}
.badge {
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 0.85em;
    font-weight: bold;
    text-transform: capitalize;
}
.badge-pending { background: #f39c12; color: white; }
.badge-approved { background: #27ae60; color: white; }
.badge-rejected { background: #e74c3c; color: white; }
.btn {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85em;
    text-decoration: none;
    color: white;
    margin-right: 5px;
}
.btn-view { background: #2980b9; }
.btn:hover { opacity: 0.85; }
</style>
</head>
<body>

<div class="navbar">
  <a href="admin_dashboard.php">🏠 Dashboard</a>
  <a href="admin_stats.php">📈 Statistik</a>
  <a href="manage_bookings.php">📅 Senarai Tempahan</a>
  <a href="../logout.php" style="float:right;">🚪 Logout</a>
</div>

<div class="container">
<h2>📅 Senarai Tempahan</h2>

<!-- Filter & Search -->
<div class="filter-box">
  <form method="get" action="">
    <input type="text" name="search" placeholder="Cari event/tempat/pengguna" value="<?= htmlspecialchars($search) ?>">
    <select name="status">
      <option value="">Semua Status</option>
      <option value="pending" <?= $status=='pending'?'selected':'' ?>>Pending</option>
      <option value="approved" <?= $status=='approved'?'selected':'' ?>>Approved</option>
      <option value="rejected" <?= $status=='rejected'?'selected':'' ?>>Rejected</option>
    </select>
    <button type="submit">Tapis</button>
    <a href="manage_bookings.php" style="margin-left:10px; text-decoration:none; color:#333;">🔄 Reset</a>
  </form>
</div>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Event</th>
    <th>Tarikh</th>
    <th>Masa</th>
    <th>Tempat</th>
    <th>Urusetia</th>
    <th>Pengguna</th>
    <th>Status</th>
    <th>Tindakan</th>
</tr>
</thead>
<tbody>
<?php if ($result->num_rows > 0) { ?>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['program_name']) ?></td>
      <td><?= htmlspecialchars($row['tarikh']) ?></td>
      <td><?= htmlspecialchars($row['masa_mula']) ?> - <?= htmlspecialchars($row['masa_tamat']) ?></td>
      <td><?= htmlspecialchars($row['tempat']) ?></td>
      <td><?= htmlspecialchars($row['urusetia']) ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td>
          <span class="badge badge-<?= $row['status'] ?>">
              <?= ucfirst($row['status']) ?>
          </span>
      </td>
      <td>
          <a class="btn btn-view" href="urus_tempahan.php?id=<?= $row['id'] ?>">👁 View</a>
      </td>
  </tr>
  <?php } ?>
<?php } else { ?>
  <tr><td colspan="9" style="text-align:center;">❌ Tiada rekod dijumpai</td></tr>
<?php } ?>
</tbody>
</table>
</div>

</body>
</html>
