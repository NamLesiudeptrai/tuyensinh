<?php
require_once 'connect.php';

// Lấy dữ liệu từ form
$maNganh = $_POST['ma_nganh'];
$tenNganh = $_POST['ten_nganh'];
$diemTotNghiep = $_POST['diem_tot_nghiep'];
$diemDanhGiaNangLuc = $_POST['diem_danh_gia_nang_luc'];
$diemHocBa = $_POST['diem_hoc_ba'];
$nam = $_POST['nam'];
// Chuẩn bị truy vấn chèn dữ liệu
$sql = "INSERT INTO diem (ma_nganh, ten_nganh, diem_tot_nghiep, diem_danh_gia_nang_luc, diem_hoc_ba, nam)
        VALUES ('$maNganh', '$tenNganh', '$diemTotNghiep', '$diemDanhGiaNangLuc', '$diemHocBa', '$nam')";
// Thực thi truy vấn
if ($conn->query($sql) === TRUE) {
    echo "Dữ liệu đã được đẩy lên CSDL thành công.";
} else {
    echo "Lỗi: " . $sql . "<br>" . $conn->error;
}
// Đóng kết nối đến CSDL
$conn->close();
?>
