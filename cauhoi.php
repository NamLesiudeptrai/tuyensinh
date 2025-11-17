<?php
include_once 'head.php';
require_once 'connect.php';

// Chuẩn bị câu truy vấn SELECT
$sql = "SELECT * FROM cauhoi";
$result = $conn->query($sql);

// Kiểm tra và hiển thị dữ liệu
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<h2>" . $row['title'] . "</h2>";
        echo "<p>" . nl2br($row['content']) . "</p>";
        echo "<hr>";
    }
} else {
    echo "Không có dữ liệu để hiển thị.";
}

// Đóng kết nối
$conn->close();

?>