<?php
include("inc/connect.inc");

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($q === '') exit;

$q_safe = mysqli_real_escape_string($con, $q);

$sql = "SELECT tenhp FROM hocphan WHERE tenhp LIKE '%$q_safe%' LIMIT 10";
$rs = mysqli_query($con, $sql);

if (!$rs) {
    echo "<div style='color:red;'>Lỗi truy vấn: " . mysqli_error($con) . "</div>";
    exit;
}

if (mysqli_num_rows($rs) > 0) {
    while ($row = mysqli_fetch_assoc($rs)) {
        $ten = htmlspecialchars($row['tenhp'], ENT_QUOTES, 'UTF-8');
        echo "<div onclick=\"selectItem('{$ten}')\">{$ten}</div>";
    }
} else {
    echo "<div style='color:#888;'>Không tìm thấy kết quả</div>";
}
?>
