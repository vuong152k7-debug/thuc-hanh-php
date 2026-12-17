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

$sinhVien = [
    ["name" => "Nguyễn Quốc Vượng", "class" => "CNTT2025B", "a11" => 8.5, "a12" => 9.0, "a2" => 8.0],
    ["name" => "Nguyễn Minh Hải", "class" => "CNTTD2025B", "a11" => 7.0, "a12" => 6.5, "a2" => 7.0],
    ["name" => "Nguyễn TRung Kiên",  "class" => "CNTTD2025B", "a11" => 5.0, "a12" => 6.0, "a2" => 5.5],
    ["name" => "Trần Tuấn Sang", "class" => "CNTTD2025B", "a11" => 4.0, "a12" => 5.0, "a2" => 3.5],
    ["name" => "Nguyễn Hữu Lâm",  "class" => "CNTTD2025B", "a11" => 9.0, "a12" => 8.5, "a2" => 9.5],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px 12px; text-align: center; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>Kết quả học phần của 5 sinh viên</h2>
    <table>
        <tr>
            <th>STT</th><th>Tên</th><th>Lớp</th>
            <th>A11 (30%)</th><th>A12 (30%)</th><th>A2 (40%)</th>
            <th>Tổng kết</th><th>Phân loại</th>
        </tr>
        <?php foreach ($sinhVien as $i => $sv): ?>
            <?php $tk = tinhDiemTongKet($sv["a11"], $sv["a12"], $sv["a2"]); ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= $sv["name"] ?></td>
                <td><?= $sv["class"] ?></td>
                <td><?= $sv["a11"] ?></td>
                <td><?= $sv["a12"] ?></td>
                <td><?= $sv["a2"] ?></td>
                <td><?= $tk ?></td>
                <td><?= phanLoai($tk) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>