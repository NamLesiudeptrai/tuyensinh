<?php
// Lấy dữ liệu từ biểu mẫu
$title = $_POST['title'];
$content = $_POST['content'];
require_once 'connect.php';
// Chuẩn bị câu truy vấn chèn dữ liệu
$stmt = $conn->prepare("INSERT INTO cauhoi (title, content) VALUES (?, ?)");
$stmt->bind_param("ss", $title, $content);
// Thực hiện truy vấn
if ($stmt->execute()) {
    echo "Dữ liệu đã được chèn thành công vào CSDL.";
} else {
    echo "Lỗi khi chèn dữ liệu vào CSDL: " . $stmt->error;
}
// Đóng kết nối
$stmt->close();
$conn->close();
?>