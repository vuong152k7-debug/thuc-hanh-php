<?php
$ten = "Nguyễn Quốc Vượng";
$lop = "Lớp ...";
$gioiThieu = "Em là sinh viên ngành CNTT, đang học lập trình web với PHP và MySQL.";

$duAn = [
    ["ten" => "Website giới thiệu bản thân", "mo_ta" => "Dự án lập trình web bằng HTML, CSS, PHP."],
    ["ten" => "Ứng dụng Đặt phòng Khách sạn", "mo_ta" => "Bài tập lớn Java: Swing + JDBC + SQL Server."],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - <?= $ten ?></title>
</head>
<body>
    <h1>Xin chào, em là <?= $ten ?></h1>
    <p><?= $lop ?></p>
    <p><?= $gioiThieu ?></p>

    <h2>Các dự án đã làm</h2>
    <ul>
        <?php foreach ($duAn as $da): ?>
            <li><strong><?= $da["ten"] ?></strong>: <?= $da["mo_ta"] ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
