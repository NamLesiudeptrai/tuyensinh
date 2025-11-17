<!DOCTYPE html>

<html>
<head>
  <title>Form Đăng ký</title>
  <?php
  include_once 'head.php';
  ?>
  <style>
    
  </style>
</head>
<body>
  <form action="csdltuvan.php" method="post">
    <label for="ho-ten">Họ và tên:</label>
    <input type="text" id="ho-ten" name="hoten" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="so-dien-thoai">Số điện thoại:</label>
    <input type="text" id="so-dien-thoai" name="sdt" required>

    <label for="nganh-quan-tam">Ngành quan tâm:</label>
    <input type="text" id="nganh-quan-tam" name="nganh">

    <label for="noi-dung">Nội dung:</label>
    <textarea id="noi-dung" name="noidung" rows="4" cols="50" required></textarea>

    <input type="submit" value="Đăng ký">
  </form>
<?php
include_once 'botpress.php';
include_once 'footer.php';
?>
</body>
<style>
  body {
    font-family: Arial, sans-serif;
  }

  form {
    max-width: 400px;
    margin: 20px auto;
  }

  label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
  }

  input[type="text"],
  input[type="email"],
  input[type="tel"],
  textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    margin-bottom: 10px;
  }

  textarea {
    height: 100px;
  }

  input[type="submit"] {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  input[type="submit"]:hover {
    background-color: #45a049;
  }
  footer {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100px;
      margin: 0;
    }
    
    .contact-info {
      text-align: center;
    }
</style>
</html>