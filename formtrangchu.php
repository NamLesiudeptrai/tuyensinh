<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <title>Form nhập dữ liệu</title>
</head>
<body>
<div class="container">
  <h2>Form nhập dữ liệu trang chủ</h2>
  <form action="csdltrangchu.php" method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label for="title">Tiêu đề:</label>
      <input type="text" class="form-control" id="title" name="title" required>
    </div>
    <div class="form-group">
      <label for="content">Nội dung:</label>
      <textarea class="form-control" id="content" name="content" required></textarea>
    </div>
    <div class="form-group">
      <label for="img">Ảnh:</label>
      <input type="file" class="form-control-file" id="img" name="img" required>
    </div>  
    <div class="form-group">
      <label for="date">Ngày cập nhật:</label>
      <input type="date" class="form-control" id="date" name="date" required>
    </div>
    <button type="submit" class="btn btn-primary">Gửi</button>
  </form>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
</body>
</html>