<?php
session_start();

// ================== CẤU HÌNH ADMIN LOGIN ==================
$admin_password = "123456"; // <-- Thay đổi mật khẩu tại đây!!

// ================== ĐĂNG XUẤT ==================
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: admin.php");
    exit;
}

// ================== KHI CHƯA LOGIN → HIỆN FORM LOGIN ==================
if(!isset($_SESSION['admin'])){

    // Nếu submit form login
    if(isset($_POST['password'])){
        if($_POST['password'] === $admin_password){
            $_SESSION['admin'] = true;
            header("Location: admin.php");
            exit;
        } else {
            $error = "❌ Sai mật khẩu!";
        }
    }

    ?>
    <!DOCTYPE html>
    <html>
    <head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
    body{
        margin:0;height:100vh;display:flex;justify-content:center;align-items:center;
        background:linear-gradient(135deg,#1f1c2c,#928dab);
        font-family:'Poppins',sans-serif;color:white;
    }
    .login{
        width:360px;padding:35px;text-align:center;
        background:rgba(255,255,255,0.12);backdrop-filter:blur(10px);
        border-radius:14px;box-shadow:0 0 25px rgba(255,255,255,0.25);
    }
    input{
        width:90%;padding:12px;margin-top:15px;font-size:16px;
        border:none;border-radius:6px;
    }
    button{
        width:95%;padding:12px;margin-top:18px;
        background:#ffd029;color:#000;border:none;font-weight:600;
        font-size:16px;border-radius:6px;cursor:pointer;
    }
    button:hover{background:#ffbe00;}
    </style>
    </head>
    <body>
    <div class="login">
        <h2>🔐 Admin Login</h2>
        <form method="POST">
            <input type="password" name="password" placeholder="Nhập mật khẩu quản trị...">
            <button type="submit">Đăng nhập</button>
        </form>
        <p style="color:#ffcece;"><?php if(isset($error)) echo $error; ?></p>
        <br>
        <a href="https://tananh.id.vn/" style="color:#ffe97d;">⬅ Về trang chủ</a>
    </div>
    </body>
    </html>
    <?php
    exit();
}

// ================== KHI ĐÃ LOGIN → LOAD DASHBOARD ==================
$host="sql102.infinityfree.com"; $user="if0_40553548"; $pass="0975372230Soai"; $db="if0_40553548_tananh";
$conn = mysqli_connect($host,$user,$pass,$db);
if(!$conn) die("DB Error!");

if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM message WHERE id=".$_GET['delete']);
    header("Location: admin.php");
}

$search = $_GET['search'] ?? "";
$data = mysqli_query($conn,"SELECT * FROM message WHERE user LIKE '%$search%' OR message LIKE '%$search%' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
    <link rel="icon" href="https://i.ibb.co/KcpwjMTx/Screenshot-2025-12-05-005415-removebg-preview.png" type="image/x-icon">
<style>
body{
    margin:0;background:#121212;color:white;font-family:Poppins,sans-serif;
}
.sidebar{
    width:230px;height:100vh;position:fixed;top:0;left:0;
    background:#1e1e1e;padding-top:30px;
}
.sidebar h2{text-align:center;margin-bottom:25px;color:#f9d342;}
.sidebar a{
    display:block;padding:14px 20px;color:white;text-decoration:none;font-size:15px;
}
.sidebar a:hover{background:#333;}

.main{
    margin-left:235px;padding:30px;
}
h1{color:#f9d342;}

table{
    width:100%;margin-top:20px;border-collapse:collapse;
    background:#1b1b1b;color:#fff;border-radius:8px;overflow:hidden;
}
th,td{padding:12px;border-bottom:1px solid #333;}
th{background:#3d3d3d;}
td a{color:#ff6b6b;font-weight:bold;text-decoration:none;}
td a:hover{color:#ff3b3b;}

.search-box input{
    padding:10px 14px;border-radius:6px;border:none;width:280px;font-size:15px;
}
.search-box button{
    padding:10px;border-radius:6px;border:none;background:#f9d342;color:black;font-weight:600;cursor:pointer;
}
.search-box button:hover{background:#ffcb00;}

.logout{
    background:#ff6b6b;display:inline-block;margin-top:25px;padding:8px 14px;color:#fff;
    text-decoration:none;border-radius:6px;font-weight:bold;
}
.logout:hover{background:#ff4b4b;}
</style>
</head>
<body>

<div class="sidebar">
    <h2>⚙ ADMIN</h2>
    <a href="admin.php">📩 Tin nhắn</a>
    <a href="https://tananh.id.vn/">🏠 Về trang chủ</a>
    <a href="admin.php?logout=1" class="logout">🚪 Đăng xuất</a>
</div>

<div class="main">
<h1>📩 Tin nhắn khách gửi</h1>

<form class="search-box" method="GET">
    <input type="text" name="search" placeholder="Tìm theo tên hoặc nội dung..." value="<?= $search ?>">
    <button>🔍 Tìm</button>
</form>

<table>
<tr>
    <th style="width:60px;">STT</th>
    <th style="width:200px;">Người gửi</th>
    <th>Nội dung</th>
    <th style="width:70px;">Xóa</th>
</tr>

<?php 
$stt = 1;
while($row=mysqli_fetch_assoc($data)): 
?>
<tr>
    <td><?= $stt++ ?></td>
    <td><?= $row['user'] ?></td>
    <td><?= nl2br($row['message']) ?></td>
    <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Xóa tin nhắn?')">🗑</a></td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
