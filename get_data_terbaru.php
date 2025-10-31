<?php
include 'koneksi.php'; // Menyambungkan ke database

// Mengambil 1 data paling baru
$sql = "SELECT suhu, ph, waktu FROM data_sensor ORDER BY waktu DESC LIMIT 1";
$result = $conn->query($sql);

$data = array();
if ($result && $result->num_rows > 0) {
  $data = $result->fetch_assoc();
}
$conn->close();

header('Content-Type: application/json');
echo json_encode($data); // Mengubah data menjadi format JSON
?>