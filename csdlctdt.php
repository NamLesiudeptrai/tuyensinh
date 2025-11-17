<?php
require_once 'connect.php';
// Lấy dữ liệu từ biểu mẫu và thực hiện các thao tác với cơ sở dữ liệu
$nganh = $_POST['nganh'];
$trinhdo = $_POST['trinhdo'];
$manganh = $_POST['manganh'];
$loaidao = $_POST['loaidao'];
$thoigian = $_POST['thoigian'];
$tinchi = $_POST['tinchi'];
// Thực hiện truy vấn để chèn dữ liệu vào cơ sở dữ liệu
$sql = "INSERT INTO ctdt (nganh, trinhdo, manganh, loaidao, thoigian, tinchi) VALUES ('$nganh', '$trinhdo', '$manganh', '$loaidao', '$thoigian', '$tinchi')";
if ($conn->query($sql) === TRUE) {
    echo "Dữ liệu đã được gửi thành công";
} else {
    echo "Lỗi: " . $sql . "<br>" . $conn->error;
}
// Đóng kết nối
$conn->close();
?>