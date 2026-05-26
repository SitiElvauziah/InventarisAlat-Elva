<?php
include "config/db.php";

$id_lokasi = $_GET['id_lokasi'];

$data = $conn->query("SELECT * FROM talat WHERE id_lokasi='$id_lokasi'");

echo "<option value=''>-- Pilih Alat --</option>";

while ($d = $data->fetch_assoc()) {
    echo "<option value='{$d['id_alat']}'>{$d['nama_alat']}</option>";
}