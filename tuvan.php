<?php
require_once 'connect.php';

// Truy vấn SQL để lấy dữ liệu từ CSDL
$sql = "SELECT * FROM tuvan";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Duyệt qua từng dòng dữ liệu và hiển thị trên màn hình
    while ($row = $result->fetch_assoc()) {
        echo "Họ và tên: " . $row['hoten'] . "<br>";
        echo "Email: " . $row['email'] . "<br>";
        echo "Số điện thoại: " . $row['sdt'] . "<br>";
        echo "Ngành quan tâm: " . $row['nganh'] . "<br>";
        echo "Nội dung: " . $row['noidung'] . "<br>";
        echo "<hr>";
    }
} else {
    echo "Không có dữ liệu.";
}
$conn->close();
include_once 'botpress.php';
?>
