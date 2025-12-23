<?php
require_once "User.php";
$user = new User();
$users = $user->getAlldata();


if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $user->tambahData($nama, $email);
    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data User</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.3.5/css/dataTables.bootstrap5.css" rel="stylesheet">


</head>

<body>

    <div class="container mt-5">

        <h1>Daftar Data User 1</h1>

        <form action="" method="post">
            <input type="text" name="nama" placeholder="Masukkan nama...">
            <input type="email" name="email" placeholder="Masukkan email...">
            <button name="tambah" class="btn btn-sm btn-primary">tambah</button>
        </form>

        <table class="table table-bordered mt-4" id="example">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) { ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['nama']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td>
                            <a href="edite.php?id=<?php echo $user['id']; ?>">edit</a>
                            <a href="delete.php?id=<?php echo $user['id']; ?>"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">delete</a>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap5.js"></script>

    <script>
        $(document).ready(function () {
            $('#example').DataTable();
        });
    </script>

</body>

</html>