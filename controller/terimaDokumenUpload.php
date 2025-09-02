<?php
$uploadedfile=$_FILES['uploadedfile']['name'];
$target_path="upload/";
$target_path=$target_path . basename( $_FILES['uploadedfile']['name'] );
if (move_uploaded_file($_FILES['uploadedfile']['tmp_name'],$target_path))
{
    $myfile = fopen("upload/".basename($_FILES['uploadedfile']['name']), "r") or die("Unable to open file!");
    //echo fread($myfile,filesize("upload/".basename($_FILES['uploadedfile']['name'])));
    //echo $_POST["kelas"];

    include "../koneksi/koneksi.php";

    $dokumen = $_POST['dokumen'];
    $class = $_POST['class'];

    $sql = "INSERT INTO tb_dokumen(id_dokumen, deskripsi_dokumen, munafik, dukung, maju, jelek, kecewa, class) VALUES (NULL, '".fread($myfile,filesize("upload/".basename($_FILES['uploadedfile']['name'])))."', 0, 0, 0, 0, 0, ".$_POST["kelas"].")";

    echo $sql;

    if ($conn->query($sql) === TRUE) {
        header("Location:" . "../dokumenRead.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();

    fclose($myfile);
}
else
{
    echo("File Tidak Dapat Di Uploading, Silahkan Coba Lagi!");
}
?>





