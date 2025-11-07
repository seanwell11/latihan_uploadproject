
<?php  
//Area php
include 'koneksi.php';
if (isset($_POST['Register'])) {
    $username = $_POST['username'];
    $nama = $_POST['nama'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    

    $query= "INSERT INTO users (username,nama , password) VALUES ('$username', '$nama', '$password')";
    $result =mysqli_query($koneksi, $query);

    if($result){
        echo"<script>alert('Berhasil mendaftar! Silahkan login.'); window.location.href='login.php';</script>";
    }
        else {
            echo "Gagal mendaftar: " . mysqli_error($koneksi);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Register Page</h2>
        <fieldset>
            <legend>Form Register</legend>
                <form action="" method="POST">
                    <label for="username">Masukkan Username:</label><br>
                    <input type="text" id="username" name="username" required><br><br>
                    <label for="nama">Masukan Nama Lengkap:</label><br>
                    <input type="text" id="nama" name="nama" required><br><br>
                    <label for="password">Masukan Password:</label><br>
                    <input type="password" id="password" name="password" required><br><br>
                    <input type="submit" name="Register"value="Register">
                </form>
        </fieldset>
        <a href="login.php">Kembali ke Login page</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>