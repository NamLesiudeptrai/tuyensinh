<!DOCTYPE html>
<html>
<head>
    <title>Chương trình đào tạo</title>
</head>
<body>
    <?php
    include_once 'head.php';
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chương Trình Đào Tạo</title>

   
</head>
<body>
    <div class="container">
        <h1 class="line">CHƯƠNG TRÌNH ĐÀO TẠO</h1>
        <table>
            <thead>
                <tr>
                    <th>Ngành</th>
                    <th>Trình độ</th>
                    <th>Mã ngành</th>
                    <th>Loại đào tạo</th>
                    <th>Thời gian</th>
                    <th>Tín chỉ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require_once 'connect.php';
                // Thực hiện truy vấn để lấy dữ liệu từ cơ sở dữ liệu
                $sql = "SELECT * FROM ctdt";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    // Hiển thị dữ liệu đã lưu
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['nganh'] . "</td>";
                        echo "<td>" . $row['trinhdo'] . "</td>";
                        echo "<td>" . $row['manganh'] . "</td>";
                        echo "<td>" . $row['loaidao'] . "</td>";
                        echo "<td>" . $row['thoigian'] . "</td>";
                        echo "<td>" . $row['tinchi'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Không có dữ liệu</td></tr>";
                }
                // Đóng kết nối
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
<?php
include_once 'footer.php';
?>
</html>
<style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .line {
            text-align: center;
            margin: 20px 0;
            color: red;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #333;
            color: white;
        }
    </style>
