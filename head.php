<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>
</head>

<body>
    <header>
        <div class="header-left">
            <div class="logo">
                <img src="http://tthtdt.hpmu.edu.vn/uploads/news/2019_09/tuyen-sinh.jpg" alt="">
            </div>
            <nav>
                <ul>
                    <li>
                        <a href="trangchu.php" class="active">Trang chủ</a>
                    </li>
                    <li>
                        <a href="diemchuan.php">Điểm chuẩn trúng tuyển</a>
                    </li>
                    <li>
                        <a href="ctdt.php">Chương trình đào tạo</a>
                    </li>
                    <li>
                        <a href="cauhoi.php">Câu hỏi thường gặp</a>
                    </li>
                    <li>
                        <a href="formtuvan.php">Đăng ký tư vấn</a>
                    </li>
                    <li>
                        <a href="csvc.php">Cơ sở vật chất</a>
                    </li>
                </ul>
            </nav>
        </div>
        <div class="header-right">
            <div class="hamburger">
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>
    </header>
    <script>
        hamburger = document.querySelector(".hamburger");
        nav = document.querySelector("nav");
        hamburger.onclick = function() {
            nav.classList.toggle("active");
        }
    </script>
</body>
<style>
    * {
  padding: 0;
  margin: 0;
  box-sizing: border-box;
  text-decoration: none;
  list-style: none;
  font-family: "ubuntu";
}

img {
  width: 100%;
}

header {
  height: 120px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 50px;
  background: #2379cf;
}

header .header-left {
  display: flex;
  align-items: center;
}

header .header-left .logo {
  width: 140px;
}

header .header-left nav {
  margin-left: 50px;
}

header .header-left nav ul {
  display: flex;
}

nav ul li a {
  display: block;
  color: #cfd9e0;
  font-size: 18px;
  padding: 5px 10px;
  transition: 0.2s;
}

nav ul li a:hover,
nav ul li a.active {
  color: #fff;
}

header .header-right {
  display: flex;
  align-items: center;
}

header .header-right .hamburger {
  margin-left: 20px;
  cursor: pointer;
  display: none;
}

header .header-right .hamburger div {
  width: 30px;
  height: 5px;
  margin: 6px 0;
  background: #fff;
}


@media only screen and (max-width: 1000px) {
  header {
    padding: 0 20px;
  }

  header .header-right .hamburger {
    display: block;
  }

  header .header-left nav {
    margin: 0;
    position: absolute;
    top: -100%;
    left: 0;
    width: 100%;
    height: fit-content;
    background-color: #2379cf;
    padding: 20px;
    transition: 0.3s;
    text-align: center;
    z-index: -1;
  }

  header .header-left nav.active {
    top: 120px;
  }

  header .header-left nav ul {
    display: block;
  }
}
</style>
</html>