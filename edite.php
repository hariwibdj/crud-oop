<?php
require_once "User.php";
$user = new User();
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = $user->getDataById($id);
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $user->updateData($id, $nama, $email);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <input type="text" name="nama" placeholder="Masukkan nama..." value="<?= $data['nama']; ?>">
        <input type="email" name="email" placeholder="Masukkan email..." value="<?= $data['email']; ?>">
        <button name="update">Upate</button>
    </form>

</body>

</html>