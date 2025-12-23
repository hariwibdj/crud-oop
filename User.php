<?php
require_once 'Database.php';

class User extends Database
{
    function getAlldata()
    {
        $query = "SELECT * FROM user";
        $result = $this->getKoneksi()->query($query);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    function tambahData($nama, $email)
    {
        $query = "INSERT INTO user (nama, email) VALUES ('$nama', '$email')";
        return $this->getKoneksi()->query($query);
    }

    function hapus($id)
    {
        $query = "DELETE FROM user WHERE id = $id";
        return $this->getKoneksi()->query($query);
    }

    function getDataById($id)
    {
        $query = "SELECT * FROM user WHERE id = $id";
        $result = $this->getKoneksi()->query($query);
        return $result->fetch_assoc();
    }

    function updateData($id, $nama, $email)
    {
        $query = "UPDATE user SET nama = '$nama', email = '$email' WHERE id = $id";
        return $this->getKoneksi()->query($query);
    }

}