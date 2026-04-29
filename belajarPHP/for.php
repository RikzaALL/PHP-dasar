<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="">
        Jumlah File yang akan di upload
        <input type="text" id="jumlah" name="jumlah" required><br><br>
        <input type="submit" value="Submit">
    </form>
    <?php
    $jumlah = $_POST['jumlah'];
    for ($i = 1; $i <= $jumlah; $i++) {
        echo "File ke-$i: <input type='file' name='name$i'><br>";
    }
    ?>
</html>