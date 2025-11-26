<?php
// Nếu file ds.php nằm trong thư mục style/, dùng đường dẫn ../inc/connect.inc
include("../inc/connect.inc");

// Lấy tham số lop (tránh undefined index)
$lop = isset($_GET['lop']) ? trim($_GET['lop']) : '';

if ($lop === '') {
    echo "<div style='padding:8px;'>Vui lòng chọn lớp.</div>";
    exit;
}

// Tránh SQL injection
$lop_safe = mysqli_real_escape_string($con, $lop);

// Truy vấn
$sql = "SELECT * FROM sinhvien WHERE lop='{$lop_safe}'";
$rs = mysqli_query($con, $sql);

// Kiểm tra lỗi truy vấn
if (!$rs) {
    echo "<div style='color:red;padding:8px;'>Lỗi truy vấn: " . mysqli_error($con) . "</div>";
    exit;
}

if (mysqli_num_rows($rs) == 0) {
    echo "<div style='padding:8px;'>Không có sinh viên nào thuộc lớp <strong>{$lop_safe}</strong>.</div>";
    exit;
}

// Tạo bảng giống như bạn yêu cầu
echo "<table border='1' cellspacing='0' cellpadding='6' style='border-collapse:collapse; width:100%;'>
    <tr class='hd'>
        <td align='center'>STT</td>
        <td align='center'>Mã số</td>
        <td align='center'>Họ tên</td>
        <td align='center'>Địa chỉ</td>
    </tr>";

$tt = 1;
while ($row = mysqli_fetch_assoc($rs)) {
    // LƯU Ý: tên cột trong DB có thể là 'masv' hoặc 'mssv'. Mình dùng 'masv' theo file bạn gửi trước.
    $masv = isset($row['masv']) ? $row['masv'] : (isset($row['mssv']) ? $row['mssv'] : '');
    $hoten = isset($row['hoten']) ? $row['hoten'] : '';
    $diachi = isset($row['diachi']) ? $row['diachi'] : '';

    echo "<tr>
        <td align='center'>{$tt}</td>
        <td>{$masv}</td>
        <td>{$hoten}</td>
        <td>{$diachi}</td>
    </tr>";
    $tt++;
}

echo "</table>";
?>
