<?php
require_once 'connect.php';
if (isset($_GET['nam'])) {
    $nam = $_GET['nam'];
    // Chuẩn bị truy vấn lấy dữ liệu từ CSDL
    $sql = "SELECT * FROM diem WHERE nam = '$nam'";
    // Thực thi truy vấn
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        // Xuất bảng dữ liệu
        echo "<table>";
        echo "<tr><th>Mã ngành</th><th>Tên ngành</th><th>Điểm tốt nghiệp</th><th>Điểm đánh giá năng lực</th><th>Điểm học bạ</th><th>Năm</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['ma_nganh'] . "</td>";
            echo "<td>" . $row['ten_nganh'] . "</td>";
            echo "<td>" . $row['diem_tot_nghiep'] . "</td>";
            echo "<td>" . $row['diem_danh_gia_nang_luc'] . "</td>";
            echo "<td>" . $row['diem_hoc_ba'] . "</td>";
            echo "<td>" . $row['nam'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Không có dữ liệu cho năm '$nam'.";
    }
    // Giải phóng bộ nhớ sau khi sử dụng kết quả truy vấn
    $result->free_result();
}
// Đóng kết nối đến CSDL
$conn->close();
?>