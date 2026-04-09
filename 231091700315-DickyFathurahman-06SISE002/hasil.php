<?php
$no_hp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
$merk_hp = isset($_POST['merk_hp']) ? trim($_POST['merk_hp']) : '';

if ($no_hp === '' || $merk_hp === '') {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hasil Data Handphone</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
        }
        table {
            margin: auto;
            border-collapse: collapse;
            width: 80%;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
        }
        th {
            background: #ccc;
        }
    </style>
</head>
<body>

<h2>Data Handphone</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nomor Handphone</th>
        <th>Merk Handphone</th>
        <th>Harga</th>
    </tr>

    <tr>
        <td>1</td>
        <td><?php echo htmlspecialchars($no_hp, ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($merk_hp, ENT_QUOTES, 'UTF-8'); ?></td>
        <td> - </td>
    </tr>
</table>

<br>
<a href="index.php">Kembali</a>

</body>
</html>
