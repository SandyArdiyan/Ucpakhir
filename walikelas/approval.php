<?php
include '../config/koneksi.php';

if(isset($_GET['approve'])){

    $id = $_GET['approve'];

    mysqli_query($conn,"
    UPDATE wajah
    SET status='approved'
    WHERE id='$id'
    ");
}

$data = mysqli_query($conn,
"SELECT * FROM wajah
WHERE status='pending'");
?>

<table border="1">
<?php while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
<td>
<img src="../uploads/<?=
$d['foto']
?>" width="100">
</td>

<td>
<a href="?approve=<?=
$d['id']
?>">
Approve
</a>
</td>
</tr>
<?php } ?>
</table>