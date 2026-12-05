<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pratikum"; // Sesuaikan dengan nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$sql = "SELECT kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu FROM mata_kuliah";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 20px;
        }
        table {
            border-collapse: collapse;
            width: auto;
        }
        th, td {
            border: 1px solid #888;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <p>Koneksi database berhasil!</p>
    <h2>DAFTAR DATA MATA KULIAH</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Semester</th>
                <th>Jenis</th>
                <th>Dosen Pengampu</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . htmlspecialchars($row['kode_mk']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_mk']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['sks']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['semester']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['dosen_pengampu']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>Data mata kuliah kosong.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
<?php
mysqli_close($conn);
?>