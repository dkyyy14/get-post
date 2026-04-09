<!DOCTYPE html>
<html>
<head>
    <title>Data Handphone</title>
    <style>
        body {
            font-family: Arial;
            background: #eee;
            text-align: center;
        }
        .container {
            width: 500px;
            margin: auto;
            background: #ddd;
            padding: 20px;
            border-radius: 10px;
        }
        input {
            width: 250px;
            padding: 10px;
            margin: 10px;
            background: #8fb3d9;
            border: 2px solid black;
        }
        button {
            padding: 10px 30px;
            background: #8fb3d9;
            border: 2px solid black;
            font-size: 20px;
            cursor: pointer;
        }
        hr {
            border: 2px solid black;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Handphone</h2>
    <hr>

    <form method="POST" action="hasil.php">
        <label>Nomor handphone</label><br>
        <input type="text" name="no_hp" required><br>

        <label>Merk handphone</label><br>
        <input type="text" name="merk_hp" required><br>

        <hr>

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>
