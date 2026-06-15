<?php
include '../config/koneksi.php';

$user_id = $_POST['user_id'];

mysqli_query($conn,"
INSERT INTO absensi(
user_id,
tanggal,
jam,
status
)
VALUES(
'$user_id',
CURDATE(),
CURTIME(),
'Hadir'
)
");
?>