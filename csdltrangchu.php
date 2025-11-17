<?php
require_once 'connect.php';
// Xử lý biểu mẫu khi nhận dữ liệu POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = $_FILES['img']['name'];
    $date = $_POST['date'];

    // Tạo thư mục lưu trữ ảnh nếu chưa tồn tại
    $uploadDir = "img/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    // Di chuyển tệp tin ảnh đến thư mục lưu trữ
    $targetFile = $uploadDir . basename($_FILES["img"]["name"]);
    move_uploaded_file($_FILES["img"]["tmp_name"], $targetFile);
    // Thực hiện truy vấn để chèn dữ liệu vào CSDL
    $sql = "INSERT INTO trangchu (title, content, img, date) VALUES ('$title', '$content', '$image', '$date')";
    if ($conn->query($sql) === TRUE) {
        echo "Dữ liệu đã được đẩy lên CSDL thành công.";
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}
// Đóng kết nối đến CSDL
$conn->close();
?>