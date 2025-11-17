<?php
include_once 'head.php';
?>
<h1>Cơ sở vật chất</h1>
<p>Trường được xây dựng với quy mô diện tích 6.006m2, bình quân 40,04m2/trẻ (theo quy định của Điều lệ Trường mầm non là ở thành phố là 8m2/trẻ, ở nông thôn là 12m2/trẻ) .
Phòng học rộng rãi, thoáng mát với ánh sáng tự nhiên. Mỗi phòng học đều được trang bị đồ dùng đồ chơi đầy đủ, hiện đại có tính giáo dục cao và đảm bảo an toàn cho trẻ.
Bên cạnh đó, trong khuôn viên Trường Đại học Tây Nguyên có nhiều môi trường cho trẻ quan sát, trải nghiệm.</p>
<?php
require_once 'connect.php';
// Lấy tất cả bản ghi từ cơ sở dữ liệu
$sql = "SELECT * FROM csvc";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Xuất dữ liệu cho mỗi bản ghi
    $count = 0; // Bộ đếm để theo dõi số lượng bản ghi
    while ($row = $result->fetch_assoc()) {
        $image = $row["image"];
        $name = $row["name"];
        $content = $row["content"];

        if ($count % 3 == 0) {
            echo "<div class='row'>"; // Bắt đầu một dòng mới
        }
        echo "<div class='column'>"; // Đối tượng cột với lề
        echo "<p><strong></strong> <img src='img/$image' alt='Hình ảnh đã tải lên' height='320'></p>";
        echo "<p><strong></strong> $name</p>";
        echo "<p><strong></strong> $content</p>";
        echo "</div>";

        if ($count % 3 == 2) {
            echo "</div>"; // Kết thúc dòng hiện tại sau ba cột
        }
        $count++;
    }
    if ($count % 3 != 0) {
        echo "</div>"; // Kết thúc dòng cuối cùng nếu nó chứa ít hơn ba cột
    }
} else {
    echo "Không có thông tin để hiển thị.";
}
$conn->close();
?>
<style>
    h1{
        text-align: center;
    }
    .row {
        display: flex;
    }
    .column {
        flex: 1;
        margin: 10px;
    }
</style>