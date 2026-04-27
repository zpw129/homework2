<?php
// 数据库配置（
$host = '127.0.0.1';
$user = 'root';
$pass = '';        
$dbname = 'school';
$port = 3307;      

// 创建连接（
$conn = new mysqli($host, $user, $pass, $dbname, $port);

// 检查连接
if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// 查询学生数据
$sql = "SELECT id, realname, gender FROM student";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>学生信息列表</title>
    <style>
        table{border-collapse:collapse;width:500px;margin:20px auto}
        th,td{border:1px solid #333;padding:8px;text-align:center}
        th{background:#f2f2f2}
        h2{text-align:center}
    </style>
</head>
<body>
    <h2>School 学生信息表</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>姓名</th>
            <th>性别</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?=$row['id']?></td>
            <td><?=$row['realname']?></td>
            <td><?=$row['gender']?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php $conn->close(); ?>