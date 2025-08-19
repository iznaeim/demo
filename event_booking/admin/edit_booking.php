<?php
include '../db.php';
include '../functions.php';
require_login();

// Pastikan hanya admin boleh akses
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../user_dashboard.php");
    exit();
}

// Dapatkan ID booking
if (!isset($_GET['id'])) {
    die("ID tempahan tidak sah.");
}
$id = intval($_GET['id']);

// Ambil data tempahan sedia ada
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    die("Tempahan tidak dijumpai.");
}

// Update tempahan bila submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $program_name   = $_POST['program_name'];
    $tarikh         = $_POST['tarikh'];
    $masa_mula      = $_POST['masa_mula'];
    $masa_tamat     = $_POST['masa_tamat'];
    $tempat         = $_POST['tempat'];
    $penglibatan    = isset($_POST['penglibatan']) ? implode(", ", $_POST['penglibatan']) : '';
    $urusetia       = $_POST['urusetia'];
    $pic            = $_POST['pic'];
    $jumlah_peserta = $_POST['jumlah_peserta'];
    $jamuan         = $_POST['jamuan'];
    $status         = $_POST['status']; // Admin boleh ubah status

    $stmt = $conn->prepare("UPDATE bookings 
        SET program_name=?, tarikh=?, masa_mula=?, masa_tamat=?, tempat=?, penglibatan=?, urusetia=?, pic=?, jumlah_peserta=?, jamuan=?, status=? 
        WHERE id=?");
    $stmt->bind_param("ssssssssissi", 
        $program_name, $tarikh, $masa_mula, $masa_tamat, $tempat, 
        $penglibatan, $urusetia, $pic, $jumlah_peserta, $jamuan, $status, $id);

    if ($stmt->execute()) {
        header("Location: manage_bookings.php?success=updated");
        exit();
    } else {
        echo "Ralat mengemaskini tempahan.";
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Tempahan</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
}
.container {
    padding: 30px;
    background: #fff;
    margin: 40px auto;
    max-width: 800px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
h2 { text-align: center; margin-bottom: 20px; }
label { display:block; margin:10px 0 5px; font-weight:bold; }
input, select {
    width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;
}
.checkbox-group { display:grid; grid-template-columns:repeat(2,1fr); gap:8px; }
button {
    width: 100%; background:#007bff; color:#fff; border:none;
    padding:14px; border-radius:8px; font-size:16px; margin-top:15px;
    cursor:pointer;
}
button:hover { background:#0056b3; }
</style>
</head>
<body>

<div class="container">
  <h2>Edit & Semak Tempahan</h2>
  <form method="post">
    
    <label>Nama Program:</label>
    <input type="text" name="program_name" value="<?= htmlspecialchars($booking['program_name']) ?>" required>

    <label>Tarikh:</label>
    <input type="date" name="tarikh" value="<?= $booking['tarikh'] ?>" required>

    <label>Masa Mula:</label>
    <input type="time" name="masa_mula" value="<?= $booking['masa_mula'] ?>" required>

    <label>Masa Tamat:</label>
    <input type="time" name="masa_tamat" value="<?= $booking['masa_tamat'] ?>" required>

    <label>Tempat:</label>
    <input type="text" name="tempat" value="<?= htmlspecialchars($booking['tempat']) ?>" required>

    <label>Penglibatan:</label>
    <div class="checkbox-group">
        <?php 
        $selected = explode(", ", $booking['penglibatan']);
        $options = ["PPD","TPPD","PPPD","Pengetua/PGB","Penolong Kanan","Guru","AKP"];
        foreach ($options as $opt) {
            $checked = in_array($opt, $selected) ? "checked" : "";
            echo "<label><input type='checkbox' name='penglibatan[]' value='$opt' $checked> $opt</label>";
        }
        ?>
    </div>

    <label>Urusetia:</label>
    <select name="urusetia" required>
      <?php 
      $urusList = [
        "Sektor Perancangan",
        "Sektor Pengurusan Sekolah",
        "Sektor Pembelajaran",
        "Sektor Pembangunan Murid",
        "Sektor Psikologi dan Pentaksiran",
        "Sektor Pengurusan",
        "Sektor Penilaian dan Pentaksiran"
      ];
      foreach ($urusList as $u) {
          $sel = ($booking['urusetia'] == $u) ? "selected" : "";
          echo "<option value='$u' $sel>$u</option>";
      }
      ?>
    </select>

    <label>People in Charge:</label>
    <input type="text" name="pic" value="<?= htmlspecialchars($booking['pic']) ?>" required>

    <label>Jumlah Peserta:</label>
    <input type="number" name="jumlah_peserta" value="<?= $booking['jumlah_peserta'] ?>" required>

    <label>Jamuan:</label>
    <select name="jamuan" required>
        <option value="Ada" <?= $booking['jamuan']=="Ada" ? "selected":"" ?>>Ada</option>
        <option value="Tiada" <?= $booking['jamuan']=="Tiada" ? "selected":"" ?>>Tiada</option>
    </select>

    <label>Status (Kelulusan):</label>
    <select name="status" required>
        <option value="pending" <?= $booking['status']=="pending" ? "selected":"" ?>>Pending</option>
        <option value="approved" <?= $booking['status']=="approved" ? "selected":"" ?>>Approved</option>
        <option value="rejected" <?= $booking['status']=="rejected" ? "selected":"" ?>>Rejected</option>
    </select>

    <button type="submit">💾 Simpan & Kemas Kini</button>
  </form>
</div>

</body>
</html>
