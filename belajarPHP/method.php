<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Method</title>
</head>
<body>
    <h3>Method POST</h3>
    <form method="post" action="">
        <label for="nama">Nama :</label>
        <input type="text" id="nama" name="nama" required><br><br>
        <input type="submit" value="Submit">
    </form><br>
    <?php
    $nama = $_POST['nama'];
    echo "Hello " . $nama
    ?>
</body>
</html>