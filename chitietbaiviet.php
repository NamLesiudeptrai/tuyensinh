<?php
include_once 'head.php';
require_once 'connect.php';

// Kiểm tra xem có tham số id được truyền vào không
if (isset($_GET['id'])) {
    // Lấy giá trị tham số id từ URL
    $id = $_GET['id'];

    // Truy vấn cơ sở dữ liệu để lấy thông tin chi tiết của bài viết
    $sql = "SELECT * FROM trangchu WHERE id_trangchu = $id";
    $result = $conn->query($sql);

    // Kiểm tra xem có bản ghi tồn tại hay không
    if ($result->num_rows > 0) {
        // Lấy thông tin chi tiết của bài viết
        $row = $result->fetch_assoc();
        $title = $row['title'];
        $content = nl2br($row['content']); // Chuyển đổi các dòng xuống hàng thành thẻ <br>
        $date = $row['date'];

        // Hiển thị thông tin chi tiết của bài viết
        echo "<div class='post'>";
        echo "<h1>$title</h1>";
        echo "<p>$content</p>";
        echo "<p class='date'>Ngày đăng: $date</p>";
        echo "</div>";
    } else {
        echo "Không tìm thấy bài viết.";
    }
} else {
    echo "Thiếu thông tin bài viết.";
}

// Đóng kết nối đến CSDL
$conn->close();
?>