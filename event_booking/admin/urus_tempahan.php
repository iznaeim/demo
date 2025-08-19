<?php
include '../db.php';
include '../functions.php';
require_admin();

// Approve / Reject tempahan
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    $status = '';

    if ($action === 'approve') {
        $status = "approved";
    } elseif ($action === 'reject') {
        $status = "rejected";
    }

    if (!empty($status)) {
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: urus_tempahan.php");
    exit();
}

// ---- FILTER & SEARCH ----
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$filter = isset($_GET['filter']) ? trim($_GET['filter']) : "";

$sql = "SELECT b.*, u.name, u.email 
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        WHERE 1=1";

// search by nama, email atau program
if (!empty($search)) {
    $s = "%" . $conn->real_escape_string($search) . "%";
    $sql .= " AND (u.name LIKE '$s' OR u.email LIKE '$s' OR b.program_name LIKE '$s')";
}

// filter by status
if (!empty($filter)) {
    $f = $conn->real_escape_string($filter);
    $sql .= " AND b.status = '$f'";
}

$sql .= " ORDER BY b.created_at DESC";
$result = $conn->query($sql);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Urus Tempahan</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}
.navbar {
    background-color: #333;
    overflow: hidden;
}
.navbar a {
    float: left;
    display: block;
    color: white;
    padding: 14px 20px;
    text-decoration: none;
}
.navbar a:hover {
    background-color: #575757;
}
.navbar a.right {
    float: right;
}
.container {
    padding: 30px;
    margin: 40px auto;
    max-width: 1200px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    margin-bottom: 20px;
}
.filter-bar {
    display: flex;
    justify-content: center;
    margin-bottom: 20px;
}
.filter-bar form {
    display: flex;
    gap: 10px;
}
.filter-bar input, .filter-bar select, .filter-bar button, .reset-btn {
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}
.filter-bar button {
    background: #007bff;
    color: white;
    border: none;
    cursor: pointer;
    font-weight: bold;
}
.filter-bar button:hover {
    background: #0056b3;
}
.reset-btn {
    display: inline-block;
    background: #6c757d;
    color: white;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
}
.reset-btn:hover {
    background: #5a6268;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
table th, table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}
table th {
    background: #007bff;
    color: white;
}
.status {
    font-weight: bold;
    padding: 6px 12px;
    border-radius: 6px;
}
.status.pending { background: #ffc107; color: #000; }
.status.approved { background: #28a745; color: #fff; }
.status.rejected { background: #dc3545; color: #fff; }

/* Button kemas */
.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: 0.25s ease;
    color: white;
}
.btn-approve { background: #28a745; }
.btn-approve:hover { background: #218838; }
.btn-reject { background: #dc3545; }
.btn-reject:hover { background: #c82333; }
.btn-edit { background: #ffc107; color: #000; }
.btn-edit:hover { background: #e0a800; color: #fff; }
</style>
</head>
<body>

<div class="navbar">
  <a href="admin_dashboard.php">🏠 Dashboard</a>
  <a href="admin_stats.php">📊 Statistik</a>
  <a href="urus_tempahan.php">📅 Urus Tempahan</a>
  <a href="../logout.php" class="right">🚪 Logout</a>
</div>

<div class="container">
  <h2>Senarai Tempahan Program</h2>

  <!-- Filter & Search -->
  <div class="filter-bar">
    <form method="get" action="">
      <input type="text" name="search" placeholder="Cari nama, email atau program..." value="<?= htmlspecialchars($search) ?>">
      <select name="filter">
        <option value="">Semua Status</option>
        <option value="pending" <?= ($filter=="pending"?"selected":"") ?>>Menunggu</option>
        <option value="approved" <?= ($filter=="approved"?"selected":"") ?>>Diluluskan</option>
        <option value="rejected" <?= ($filter=="rejected"?"selected":"") ?>>Ditolak</option>
      </select>
      <button type="submit">🔍 Cari</button>
      <a href="urus_tempahan.php" class="reset-btn">🔄 Reset</a>
    </form>
  </div>

  <table>
    <tr>
      <th>ID</th>
      <th>Pengguna</th>
      <th>Nama Program</th>
      <th>Masa</th>
      <th>Tempat</th>
      <th>Penglibatan</th>
      <th>Urusetia</th>
      <th>PIC</th>
      <th>Peserta</th>
      <th>Jamuan</th>
      <th>Status</th>
      <th>Tindakan</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?> <br><small>(<?= htmlspecialchars($row['email']) ?>)</small></td>
        <td><?= htmlspecialchars($row['program_name']) ?></td>
        <td><?= htmlspecialchars($row['masa_mula']) ?> - <?= htmlspecialchars($row['masa_tamat']) ?></td>
        <td><?= htmlspecialchars($row['tempat']) ?></td>
        <td><?= htmlspecialchars($row['penglibatan']) ?></td>
        <td><?= htmlspecialchars($row['urusetia']) ?></td>
        <td><?= htmlspecialchars($row['pic']) ?></td>
        <td><?= htmlspecialchars($row['jumlah_peserta']) ?></td>
        <td><?= htmlspecialchars($row['jamuan']) ?></td>
        <td>
          <?php if ($row['status'] === 'approved'): ?>
              <span class="status approved">Diluluskan</span>
          <?php elseif ($row['status'] === 'rejected'): ?>
              <span class="status rejected">Ditolak</span>
          <?php else: ?>
              <span class="status pending">Menunggu</span>
          <?php endif; ?>
        </td>
        <td>
          <?php if ($row['status'] === 'pending'): ?>
              <a href="urus_tempahan.php?action=approve&id=<?= $row['id'] ?>" 
                 class="action-btn btn-approve">✅ Lulus</a>
              <a href="urus_tempahan.php?action=reject&id=<?= $row['id'] ?>" 
                 class="action-btn btn-reject">❌ Tolak</a>
              <a href="edit_booking.php?id=<?= $row['id'] ?>" 
                 class="action-btn btn-edit">✏️ Edit</a>
          <?php else: ?>
              <a href="edit_booking.php?id=<?= $row['id'] ?>" 
                 class="action-btn btn-edit">✏️ Edit</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
