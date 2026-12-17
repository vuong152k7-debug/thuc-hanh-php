<?php
function tinhDiemTongKet(float $a11, float $a12, float $a2): float
{
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}

function phanLoai(float $diem): string
{
    if ($diem >= 8) {
        return "Giỏi";
    } elseif ($diem >= 6.5) {
        return "Khá";
    } elseif ($diem >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}

$loi = [];
$ketQua = null;
$name = $class = $a11 = $a12 = $a2 = "";

function kiemTraDiem(string $giaTri, string $tenDiem, array &$loi): void
{
    if ($giaTri === "") {
        $loi[] = "Điểm $tenDiem không được để trống.";
    } elseif (!is_numeric($giaTri)) {
        $loi[] = "Điểm $tenDiem phải là số.";
    } elseif ($giaTri < 0 || $giaTri > 10) {
        $loi[] = "Điểm $tenDiem phải nằm trong khoảng 0 đến 10.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name  = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");
    $a11   = trim($_POST["a11"] ?? "");
    $a12   = trim($_POST["a12"] ?? "");
    $a2    = trim($_POST["a2"] ?? "");

    if ($name === "") {
        $loi[] = "Tên sinh viên không được để trống.";
    } elseif (!preg_match("/^[\p{L} ]+$/u", $name)) {
        $loi[] = "Tên chỉ được chứa chữ cái và khoảng trắng.";
    }
    if ($class === "") {
        $loi[] = "Lớp không được để trống.";
    }

    kiemTraDiem($a11, "A11", $loi);
    kiemTraDiem($a12, "A12", $loi);
    kiemTraDiem($a2, "A2", $loi);

    if (empty($loi)) {
        $tk = tinhDiemTongKet((float)$a11, (float)$a12, (float)$a2);
        $ketQua = [
            "name"     => $name,
            "tongKet"  => $tk,
            "phanLoai" => phanLoai($tk),
        ];
    }
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập thông tin sinh viên</title>
    <style>
        label { display: inline-block; width: 120px; }
        .loi { color: red; }
        .ketqua { color: green; }
    </style>
</head>
<body>
    <h2>Nhập thông tin sinh viên</h2>

    <?php if (!empty($loi)): ?>
        <ul class="loi">
            <?php foreach ($loi as $l): ?>
                <li><?= $l ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <p><label>Tên:</label> <input type="text" name="name" value="<?= e($name) ?>"></p>
        <p><label>Lớp:</label> <input type="text" name="class" value="<?= e($class) ?>"></p>
        <p><label>Điểm A11 (30%):</label> <input type="text" name="a11" value="<?= e($a11) ?>"></p>
        <p><label>Điểm A12 (30%):</label> <input type="text" name="a12" value="<?= e($a12) ?>"></p>
        <p><label>Điểm A2 (40%):</label> <input type="text" name="a2" value="<?= e($a2) ?>"></p>
        <button type="submit">Tính kết quả</button>
    </form>

    <?php if ($ketQua): ?>
        <div class="ketqua">
            <h3>Kết quả</h3>
            <p>Tên: <?= e($ketQua["name"]) ?></p>
            <p>Điểm tổng kết: <?= $ketQua["tongKet"] ?></p>
            <p>Phân loại: <?= $ketQua["phanLoai"] ?></p>
        </div>
    <?php endif; ?>
</body>
</html>