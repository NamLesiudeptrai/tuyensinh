
<?php
include_once 'head.php';
require_once 'connect.php';
// Truy vấn cơ sở dữ liệu để lấy dữ liệu
$sql = "SELECT * FROM trangchu";
$result = $conn->query($sql);
?>
<div class="product-list">
    <?php
    // Lặp qua từng dòng dữ liệu và hiển thị 
    while ($row = $result->fetch_assoc()) {
    ?>
        <div class="product">
            <a href="chitietbaiviet.php?id=<?php echo $row['id_trangchu']?>">
                <img src="img/<?php echo $row['img']?>" alt="" >
            </a>
            <h3><?php echo $row['title']?></h3>
        </div>
    <?php
    }
    ?>
</div>
<?php
// Đóng kết nối đến CSDL
$conn->close();
include_once "dialogflow.php";
include_once 'footer.php';
?>

<style>
    .product-list {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  grid-gap: 20px;
  justify-content: center; /* Căn giữa theo chiều ngang */
  justify-items: center;
}

.product {
  padding: 10px;
}

.product img {
  width: 400px; /* Đặt chiều rộng cụ thể */
  height: 200px; /* Đặt chiều cao cụ thể */
  object-fit: cover; /* Duy trì tỷ lệ khung và cắt đi phần thừa */
}

.product .title {
  font-weight: bold;
  margin-bottom: 10px;
  text-decoration: none;
  color: black;
}
</style>


