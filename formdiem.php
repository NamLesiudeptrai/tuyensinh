<!DOCTYPE html>
<html>
<head>
  <title>Form Nhập Điểm</title>
  <!-- Đường dẫn đến các tệp CSS của Bootstrap -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
  <div class="container">
    <h2>Form Nhập Điểm</h2>

    <form action="csdldiem.php" method="POST">
      <div class="form-group">
        <label for="ma-nganh">Mã ngành:</label>
        <input type="text" class="form-control" id="ma-nganh" name="ma_nganh" required>
      </div>

      <div class="form-group">
        <label for="ten-nganh">Tên ngành:</label>
        <input type="text" class="form-control" id="ten-nganh" name="ten_nganh" required>
      </div>

      <div class="form-group">
        <label for="diem-tot-nghiep">Điểm tốt nghiệp:</label>
        <input type="text"  class="form-control" id="diem-tot-nghiep" name="diem_tot_nghiep" required>
      </div>

      <div class="form-group">
        <label for="diem-danh-gia-nang-luc">Điểm đánh giá năng lực:</label>
        <input type="text"  class="form-control" id="diem-danh-gia-nang-luc" name="diem_danh_gia_nang_luc" required>
      </div>

      <div class="form-group">
        <label for="diem-hoc-ba">Điểm học bạ:</label>
        <input type="text"  class="form-control" id="diem-hoc-ba" name="diem_hoc_ba" required>
      </div>

      <div class="form-group">
        <label for="nam">Năm:</label>
        <input type="text"  class="form-control" id="nam" name="nam" required>
      </div>

      <button type="submit" class="btn btn-primary">Gửi</button>
    </form>
  </div>

  <!-- Đường dẫn đến các tệp JavaScript của Bootstrap -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>