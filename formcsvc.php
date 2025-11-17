<!DOCTYPE html>
<html>
<head>
    <title>Form nhập cơ sở vật chất</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .form-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f2f2f2;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Form nhập cơ sở vật chất</h2>
            <form action="csdlcsvc.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="image">Hình ảnh:</label>
                    <input type="file" class="form-control" name="image-csvc" id="image" required>
                </div>

                <div class="form-group">
                    <label for="name">Tên:</label>
                    <input type="text" class="form-control" name="name-csvc" id="name" required>
                </div>

                <div class="form-group">
                    <label for="content">Nội dung:</label>
                    <textarea class="form-control" name="content-csvc" id="content" rows="5" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</body>
</html>