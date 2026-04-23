<?php include '../koneksi.php'; ?>

<form method="POST">
    Username: <input name="username"><br>
    Password: <input type="password" name="password"><br>
    Role:
    <select name="role">
        <option>admin</option>
        <option>petugas</option>
    </select><br>
    <button name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO user 
    VALUES ('','$_POST[username]','$pass','$_POST[role]')");

    header("Location: index.php");
}
?>
