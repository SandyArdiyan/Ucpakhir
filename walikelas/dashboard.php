<?php
include '../config/koneksi.php';

$data = mysqli_query($conn,"
SELECT
users.nama,
users.nis,
absensi.tanggal,
absensi.jam,
absensi.status
FROM absensi
JOIN users
ON absensi.user_id=users.id
");
?>

<table border="1">

<tr>
<th>Nama</th>
<th>NIS</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Status</th>
</tr>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?= $d['nama'] ?></td>
<td><?= $d['nis'] ?></td>
<td><?= $d['tanggal'] ?></td>
<td><?= $d['jam'] ?></td>
<td><?= $d['status'] ?></td>
</tr>

<?php } ?>

</table>