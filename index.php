<?php

require_once "config.php";
require_once "products.php";
require_once "functions.php";

$totalNilaiStok = hitungTotalNilaiStok($katalog);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <title><?php echo APP_NAME; ?></title>

    <style>

        .stok-kritis {
            background-color: #ffcccc;
        }

    </style>

</head>

<body>

    <h1><?php echo APP_NAME; ?></h1>

    <p>
        Total Nilai Stok:
        Rp <?php echo number_format($totalNilaiStok, 0, ",", "."); ?>
    </p>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Deskripsi</th>
        </tr>

        <?php foreach ($katalog as $produk): ?>

            <?php

            if ($produk["stok"] < 3) {
                $warnaBaris = "stok-kritis";
                $status = "Stok Kritis";
            } else {
                $warnaBaris = "";
                $status = "Stok Aman";
            }

            ?>

            <tr class="<?php echo $warnaBaris; ?>">

                <td><?php echo $produk["id"]; ?></td>

                <td><?php echo $produk["nama"]; ?></td>

                <td><?php echo $produk["kategori"]; ?></td>

                <td>
                    Rp <?php echo number_format($produk["harga"], 0, ",", "."); ?>
                </td>

                <td><?php echo $produk["stok"]; ?></td>

                <td><?php echo $status; ?></td>

                <td><?php echo $produk["deskripsi"]; ?></td>

            </tr>

        <?php endforeach; ?>

    </table>

</body>

</html>