<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    require_once("connect.php");
    $mhs = $con->query("SELECT * FROM Mahasiswa");
    while ($row = $mhs->fetch_assoc()) {
        extract($row);
        echo "$nim $nama $kota";
    }
    ?>
</body>

</html>