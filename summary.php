
<?php
$conn = new mysqli("localhost", "root", "", "admission_db");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ");
}


$totalQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM student
    WHERE TRIM(std_fullname) <> ''
");
$total = $totalQuery->fetch_assoc()['total'];

// จำนวนผู้สมัครระดับ ปวช.
$pvcQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM student
    WHERE std_level = 'ปวช.'
    AND TRIM(std_fullname) <> ''
");
$pvc = $pvcQuery->fetch_assoc()['total'];

// จำนวนผู้สมัครระดับ ปวส.
$pvsQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM student
    WHERE std_level = 'ปวส.'
    AND TRIM(std_fullname) <> ''
");
$pvs = $pvsQuery->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>สรุปผลการสมัครเรียน</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Prompt', sans-serif;
    background: linear-gradient(135deg, #fff0f6, #eef5ff, #f0fff5);
    min-height: 100vh;
}

/* ส่วนหัวเว็บไซต์ */
header {
    background: linear-gradient(120deg, #ff8fba, #a78bfa);
    color: white;
    text-align: center;
    padding: 25px 10px;
}

header h2 {
    font-size: 23px;
    font-weight: 600;
}

header p {
    font-size: 13px;
    margin-top: 5px;
}

/* เมนูนำทาง */
nav {
    background: white;
    text-align: center;
    padding: 14px;
    box-shadow: 0 3px 12px rgba(230,150,190,0.12);
}

nav a {
    display: inline-block;
    text-decoration: none;
    color: #8b65b9;
    font-size: 14px;
    font-weight: 500;
    margin: 0 12px;
    padding: 7px 12px;
    border-radius: 20px;
    transition: 0.3s;
}

nav a:hover,
nav a.active {
    background: #ffe1ed;
    color: #e879ad;
}

/* กล่อง Dashboard */
.dashboard {
    max-width: 1000px;
    margin: 35px auto;
    background: white;
    border: 2px solid #f5cce0;
    border-radius: 22px;
    padding: 30px 20px;
    box-shadow: 0 8px 25px rgba(230,150,190,0.15);
}

/* หัวข้อ */
.dashboard-title {
    text-align: center;
    margin-bottom: 25px;
}

.dashboard-title h2 {
    color: #e879ad;
    font-size: 23px;
    font-weight: 600;
}

.dashboard-title p {
    color: #777;
    font-size: 14px;
    margin-top: 8px;
}

/* การ์ดสถิติ */
.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.card {
    text-align: center;
    padding: 25px 10px;
    border-radius: 18px;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.04);
    border-top: 4px solid;
}

.card:hover {
    transform: translateY(-6px);
}

/* การ์ดสีชมพู */
.card:nth-child(1) {
    background: linear-gradient(145deg, #fff0f6, #ffe1ed);
    border-color: #ff83b5;
}

/* การ์ดสีฟ้า */
.card:nth-child(2) {
    background: linear-gradient(145deg, #eff9ff, #dcefff);
    border-color: #65bafa;
}

/* การ์ดสีม่วง */
.card:nth-child(3) {
    background: linear-gradient(145deg, #f7f0ff, #eadeff);
    border-color: #b18aff;
}

/* ไอคอน */
.card .icon {
    font-size: 35px;
    margin-bottom: 10px;
}

.card h3 {
    color: #62566c;
    font-size: 15px;
    font-weight: 500;
}

/* ตัวเลข */
.card .number {
    font-size: 42px;
    font-weight: 700;
    margin: 8px 0;
}

.card:nth-child(1) .number {
    color: #f06caa;
}

.card:nth-child(2) .number {
    color: #389ee4;
}

.card:nth-child(3) .number {
    color: #9870e8;
}

.card span {
    color: #888;
    font-size: 13px;
}

/* ส่วนท้าย */
footer {
    text-align: center;
    padding: 20px;
    color: #ad8ba9;
    font-size: 13px;
}

/* มือถือ */
@media(max-width: 600px) {
    .cards {
        grid-template-columns: 1fr;
    }

    nav a {
        margin: 4px;
        font-size: 13px;
    }

    .dashboard {
        margin: 20px 12px;
    }

    header h2 {
        font-size: 19px;
    }
}
</style>
</head>

<body>

<!-- ส่วนหัวเว็บไซต์ -->
<header>
    <h2>🌸 ระบบรับสมัครนักเรียนออนไลน์ 🌸</h2>
    <p>วิทยาลัยฮอร์กวอร์ต</p>
</header>

<!-- เมนูนำทาง -->
<nav>
    <a href="index.html">หน้าหลัก</a>
    <a href="register.php">สมัครเรียน</a>
    <a href="applicants.php">รายชื่อผู้สมัคร</a>

    <a href="summary.php" class="active">สรุปผล</a>

    <a href="dashboard.php" class="active">สรุปผล</a>

</nav>

<!-- ส่วนสรุปผล -->
<div class="dashboard">

    <div class="dashboard-title">
        <h2>🌷 ระบบสรุปสถิติการสมัครเรียน 🌷</h2>

        <p>
            ข้อมูลอัปเดตล่าสุด:
            <?php echo date("d-m-y"); ?>
        </p>
    </div>

    <div class="cards">

        <!-- จำนวนผู้สมัครทั้งหมด -->
        <div class="card">
            <div class="icon">👩‍🎓</div>

            <h3>จำนวนผู้สมัครทั้งหมด</h3>

            <div class="number">
                <?php echo number_format($total); ?>
            </div>

            <span>คน</span>
        </div>

        <!-- ระดับ ปวช. -->
        <div class="card">
            <div class="icon">📘</div>

            <h3>ระดับ ปวช.</h3>

            <div class="number">
                <?php echo number_format($pvc); ?>
            </div>

            <span>คน</span>
        </div>

        <!-- ระดับ ปวส. -->
        <div class="card">
            <div class="icon">🎓</div>

            <h3>ระดับ ปวส.</h3>

            <div class="number">
                <?php echo number_format($pvs); ?>
            </div>

            <span>คน</span>
        </div>

    </div>

</div>

<!-- ส่วนท้ายเว็บไซต์ -->
<footer>
    💗 © 2026 ระบบรับสมัครนักเรียนออนไลน์
    <br>
    วิทยาลัยฮอร์กวอร์ต
</footer>

</body>
</html>

<?php
$conn->close();
?>
