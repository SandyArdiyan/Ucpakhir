<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['upload'])){

    $namaFile = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../uploads/".$namaFile
    );

    mysqli_query($conn,"
    INSERT INTO wajah(
        user_id,
        foto,
        status
    )
    VALUES(
        '".$_SESSION['id']."',
        '$namaFile',
        'pending'
    )");
}
?>

<form method="post"
enctype="multipart/form-data">

<input type="file" name="foto">
<button name="upload">
Upload Wajah
</button>

</form>