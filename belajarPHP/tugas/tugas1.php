<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Method</title>
</head>
<body>
    <h3>Biodata</h3>
    <form method="post" action="output1.php">
        <label for="nama">Nama :</label>
        <input type="text" id="nama" name="nama" required><br><br>
        <label for="usia">Usia :</label>
        <input type="number" id="usia" name="usia" required><br><br>
        <label for="jurusan">Jurusan :</label>
        <input type="text" id="jurusan" name="jurusan" required><br><br>
        <label for="alamat">Alamat :</label>
        <input type="text" id="alamat" name="alamat" required><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>