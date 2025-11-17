<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin ngành Công nghệ thông tin</title>
    <!-- Liên kết tới tệp CSS của Bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>

<body>
    <h1>CHƯƠNG TRÌNH ĐÀO TẠO</h1>

    <form action="csdlctdt.php" method="post">
        <div class="mb-3">
            <label for="nganh" class="form-label">Ngành:</label>
            <input type="text" class="form-control" id="nganh" name="nganh" required>
        </div>

        <div class="mb-3">
            <label for="trinhdo" class="form-label">Trình độ đào tạo:</label>
            <input type="text" class="form-control" id="trinhdo" name="trinhdo" required>
        </div>

        <div class="mb-3">
            <label for="manganh" class="form-label">Mã ngành:</label>
            <input type="text" class="form-control" id="manganh" name="manganh" required>
        </div>

        <div class="mb-3">
            <label for="loaidao" class="form-label">Loại hình đào tạo:</label>
            <input type="text" class="form-control" id="loaidao" name="loaidao" required>
        </div>

        <div class="mb-3">
            <label for="thoigian" class="form-label">Thời gian đào tạo:</label>
            <input type="text" class="form-control" id="thoigian" name="thoigian" required>
        </div>

        <div class="mb-3">
            <label for="tinchi" class="form-label">Tổng số tín chỉ:</label>
            <input type="text" class="form-control" id="tinchi" name="tinchi" required>
        </div>

        

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    <!-- Liên kết tới tệp JavaScript của Bootstrap (nếu cần) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.min.js"></script>
</body>

</html>