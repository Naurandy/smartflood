<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smartflood Bandung</title>
</head>
<body>
    <h2>Selamat Datang di SmartFlood Bandung - Sistem Peringatan Dini Banjir Berbasis IoT</h2>

    <form action="/hasilsensor" method="POST">
        @csrf
        <label>Tujuan : </label>
        <input type="text" name="tujuan"><br><br>

        <label>Lokasi : </label>
        <select name="lokasi" require>
            <option value="k1">Dayeuhkolot</option>
            <option value="k2">Baleendah</option>
            <option value="k3">Majalaya</option></select><br><br>

        <label>Teknologi IoT yang digunakan : </label>
        <select name="teknologi" require>
            <option value="iot1">Sensor Ketinggian Air</option>
            <option value="iot2">Curah Hujan</option>
            <option value="iot3">Kelembapan Tanah</option></select><br><br>

        <button type="submit">Kirim</button>

</body>
</html>