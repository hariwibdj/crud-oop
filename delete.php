<?php
require_once "User.php";
$user = new User();
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user->hapus($id);
    header("Location: index.php");
}