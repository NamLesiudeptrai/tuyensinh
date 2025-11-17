<?php
require_once 'connect.php';
// Lấy thông tin từ biểu mẫu
$image = $_FILES["image-csvc"]["name"];
$name = $_POST["name-csvc"];
$content = $_POST["content-csvc"];
// Lưu hình ảnh trong thư mục
$targetDir = "img/"; // Thay đổi đường dẫn thư mục nếu cần
$targetFile = $targetDir . basename($image);
move_uploaded_file($_FILES["image-csvc"]["tmp_name"], $targetFile);
// Thực hiện INSERT dữ liệu vào cơ sở dữ liệu
$sql = "INSERT INTO csvc (image, name, content) VALUES ('$image', '$name', '$content')";
if ($conn->query($sql) === TRUE) {
    echo "<p><strong>Hình ảnh:</strong> <img src='$targetFile' alt='Uploaded Image' height='200'></p>";
    echo "<p><strong>Tên:</strong> " . $name . "</p>";
    echo "<p><strong>Nội dung:</strong> " . $content . "</p>";
} else {
    echo "Lỗi: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>