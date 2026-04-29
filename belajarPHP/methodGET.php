<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Method GET</h3>
    <form method="get" action="#">
        <label for="nama">Nama :</label>
        <input type="text" id="nama" name="nama" required><br><br>
        <label for="number">Umur :</label>
        <input type="number" id="number" name="number" required><br><br>
        <input type="submit" value="Submit">
    </form><br>
    <?php
    if ($_GET) {
        echo "Hello " . $_GET['nama'];
        echo "<br>";
        echo "Umur Anda " . $_GET['number'] . " Tahun";
    }
    ?>  
</body>
</html>