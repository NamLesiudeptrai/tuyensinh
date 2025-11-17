<!DOCTYPE html>
<html>
<head>
    <title>Xuất thông tin theo năm</title>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Gọi hàm xử lý sự kiện khi trang được tải
            handleYearChange();
            // Gọi hàm để xử lý sự kiện khi giá trị năm thay đổi
            $("#nam").change(function() {
                handleYearChange();
            });
            // Hàm xử lý sự kiện khi giá trị năm thay đổi hoặc trang được tải
            function handleYearChange() {
                var nam = $("#nam").val();
                $.ajax({
                    url: "xuat_thong_tin.php",
                    method: "GET",
                    data: { nam: nam },
                    success: function(data) {
                        $("#thongtin").html(data);
                    }
                });
            }
        });
    </script>
</head>
<?php
include_once 'head.php';
?>
<body>
    <label for="nam"></label>
    <select id="nam">
        <option value="2023">2023</option>
        <option value="2022">2022</option>
        <option value="2021">2021</option>
        <!-- Các tùy chọn năm khác -->
    </select>
    <div id="thongtin"></div>
</body>
<style>
    table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    padding: 8px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

table th {
    background-color: #f2f2f2;
}
#nam {
    padding: 10px;
    font-size: 16px;
    border-radius: 5px;
    background-color: #f2f2f2;
    border: 1px solid #ccc;
    width: 200px; 
    margin: 0 auto; 
    display: block; 
}
#nam option {
    font-size: 16px;
}
</style>
</html>