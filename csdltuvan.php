<?php
require_once 'connect.php';
// Lấy dữ liệu từ form đăng ký
$hoTen = $_POST['hoten'];
$email = $_POST['email'];
$soDienThoai = $_POST['sdt'];
$nganhQuanTam = $_POST['nganh'];
$noiDung = $_POST['noidung'];
// Chuẩn bị truy vấn SQL để chèn dữ liệu vào CSDL
$sql = "INSERT INTO tuvan (hoten, email, sdt, nganh, noidung)
        VALUES ('$hoTen', '$email', '$soDienThoai', '$nganhQuanTam', '$noiDung')";
if ($conn->query($sql) === TRUE) {
    // Hiển thị thông báo thành công bằng cửa sổ thông báo (alert)
    echo "<script>alert('Đăng ký thành công!');</script>";
} else {
    echo "Lỗi: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>