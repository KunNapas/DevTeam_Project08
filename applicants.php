
<?php
// เชื่อมต่อฐานข้อมูล
$host = "localhost";
$dbname = "admission_db";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch(PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $e->getMessage());
}

// รับค่าค้นหา
$keyword = trim($_GET['keyword'] ?? '');
$search_by = $_GET['search_by'] ?? 'std_fullname';

// กำหนดฟิลด์ที่อนุญาตให้ค้นหา
$allowed = [
    'citizen_id',
    'std_fullname',
    'std_level',
    'std_major'
];

// ตรวจสอบฟิลด์ค้นหา
if (!in_array($search_by, $allowed, true)) {
    $search_by = 'std_fullname';
}

// ดึงข้อมูลจากฐานข้อมูล
$sql = "SELECT * FROM student
        WHERE std_fullname IS NOT NULL
        AND TRIM(std_fullname) <> ''";

$params = [];

// ตรวจสอบว่ามีการค้นหาหรือไม่
if ($keyword !== '') {

    // ค้นหาตามฟิลด์ที่เลือก
    $sql .= " AND `$search_by` LIKE :keyword";

    $params[':keyword'] = "%" . $keyword . "%";
}

// เรียงข้อมูลจากวันที่สมัครล่าสุด
$sql .= " ORDER BY std_date DESC, id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ป้องกัน HTML
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>รายชื่อผู้สมัครเรียนล่าสุด</title>

<style>

* {
    box-sizing: border-box;
}

body {
    font-family: Tahoma, sans-serif;
    background: white;
    margin: 0;
    padding: 0;
    color: #444;
}

/* Header */
header {
    background: linear-gradient(120deg, #ff8fba, #a78bfa);
    color: white;
    text-align: center;
    padding: 25px 10px;
}

header h2 {
    font-size: 23px;
    font-weight: 600;
    margin: 0;
}

header p {
    font-size: 13px;
    margin-top: 8px;
    margin-bottom: 0;
}

/* Navbar */
.navbar {
    background: white;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 25px;
    padding: 12px;
    box-shadow: 0 3px 12px rgba(230,150,190,0.12);
}

.navbar a {
    display: inline-block;
    text-decoration: none;
    color: #8b65b9;
    font-size: 14px;
    font-weight: 500;
    padding: 8px 14px;
    border-radius: 20px;
    transition: 0.3s;
}

.navbar a:hover,
.navbar a.active {
    background: #ffe1ed;
    color: #e879ad;
}

/* Container */
.container {
    width: 100%;
    max-width: 1250px;
    margin: 30px auto;
    padding: 0 20px;
}

/* ส่วนหัวรายการ */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 2px solid #d5eaf0;
    padding-bottom: 15px;
}

.header h2 {
    font-size: 20px;
    margin: 0;
    color: #34495e;
}

/* ช่องค้นหา */
.search {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}

select, input {
    padding: 9px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-family: Tahoma;
}

.search input {
    width: 200px;
}

.search select {
    cursor: pointer;
}

/* ปุ่ม */
button {
    border: none;
    padding: 9px 15px;
    border-radius: 5px;
    cursor: pointer;
    color: white;
    font-family: Tahoma;
}

.btn-search {
    background: #2980b9;
}

.btn-search:hover {
    background: #216b9c;
}

.btn-add {
    background: #27ae60;
    text-decoration: none;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    font-size: 13px;
}

.btn-add:hover {
    background: #219150;
}

.btn-edit {
    background: #3498db;
    padding: 5px 10px;
}

.btn-delete {
    background: #e74c3c;
    padding: 5px 10px;
}

.btn-delete:hover {
    background: #c0392b;
}

/* ตาราง */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 13px;
}

th {
    background: #f4f7f9;
    padding: 12px 8px;
    text-align: left;
    color: #555;
    white-space: nowrap;
}

td {
    padding: 12px 8px;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f8fcfd;
}

.level {
    background: #e4f5fc;
    color: #1685b5;
    padding: 4px 9px;
    border-radius: 12px;
}

.date {
    color: #888;
    font-size: 11px;
    white-space: nowrap;
}

.table-box {
    overflow-x: auto;
}

/* ข้อความผลการค้นหา */
.result-info {
    margin-top: 15px;
    font-size: 13px;
    color: #888;
}

/* Responsive */
@media(max-width: 700px) {

    .container {
        padding: 0 10px;
    }

    .header {
        flex-direction: column;
        align-items: flex-start;
    }

    .search {
        width: 100%;
    }

    .search input {
        width: 100%;
        flex: 1;
    }

    .navbar {
        gap: 5px;
        padding: 10px 5px;
    }

    .navbar a {
        font-size: 12px;
        padding: 8px 10px;
    }

    header h2 {
        font-size: 19px;
    }
}

</style>
</head>

<body>

<!-- Header -->
<header>
    <h2>🌸 ระบบรับสมัครนักเรียนออนไลน์ 🌸</h2>
    <p>วิทยาลัยฮอร์กวอร์ต</p>
</header>

<!-- Navbar -->
<nav class="navbar">

    <a href="index.html">หน้าหลัก</a>

    <a href="register.php">สมัครเรียน</a>

    <a href="applicants.php" class="active">
        รายชื่อผู้สมัคร
    </a>

    <a href="summary.php">สรุปผล</a>

</nav>

<!-- เนื้อหาหลัก -->
<div class="container">

    <div class="header">

        <h2>รายชื่อผู้สมัครเรียนล่าสุด</h2>

        <!-- ฟอร์มค้นหา -->
        <form class="search" method="GET" action="applicants.php">

            <label>ค้นหาด้วย</label>

            <select name="search_by">

                <option value="std_fullname"
                    <?php echo $search_by == 'std_fullname' ? 'selected' : ''; ?>>
                    ชื่อ-นามสกุล
                </option>

                <option value="citizen_id"
                    <?php echo $search_by == 'citizen_id' ? 'selected' : ''; ?>>
                    เลขประจำตัวประชาชน
                </option>

                <option value="std_level"
                    <?php echo $search_by == 'std_level' ? 'selected' : ''; ?>>
                    ระดับชั้น
                </option>

                <option value="std_major"
                    <?php echo $search_by == 'std_major' ? 'selected' : ''; ?>>
                    สาขาวิชา
                </option>

            </select>

            <input
                type="text"
                name="keyword"
                placeholder="พิมพ์คำค้นหา"
                value="<?php echo h($keyword); ?>"
            >

            <button class="btn-search" type="submit">
                ค้นหา
            </button>

            <?php if ($keyword !== ''): ?>
                <a href="applicants.php"
                   style="text-decoration:none;color:#e879ad;">
                    ล้าง
                </a>
            <?php endif; ?>

        </form>

        <a href="register.php" class="btn-add">
            + เพิ่มผู้สมัครใหม่
        </a>

    </div>

    <!-- จำนวนผลการค้นหา -->
    <div class="result-info">
        <?php if ($keyword !== ''): ?>
            ผลการค้นหา "<?php echo h($keyword); ?>"
            พบ <?php echo count($students); ?> รายการ
        <?php else: ?>
            รายชื่อผู้สมัครทั้งหมด <?php echo count($students); ?> รายการ
        <?php endif; ?>
    </div>

    <!-- ตารางข้อมูล -->
    <div class="table-box">

        <table>

            <thead>
                <tr>
                    <th>เลขประจำตัวประชาชน</th>
                    <th>คำนำหน้า</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>ระดับชั้น</th>
                    <th>สาขาวิชา</th>
                    <th>วันที่สมัคร</th>
                    <th>ลบ</th>
                    <th>แก้ไข</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($students) > 0): ?>

                <?php foreach ($students as $row): ?>

                <tr>

                    <td>
                        <?php echo h($row['citizen_id']); ?>
                    </td>

                    <td>
                        <?php echo h($row['std_title']); ?>
                    </td>

                    <td>
                        <?php echo h($row['std_fullname']); ?>
                    </td>

                    <td>
                        <span class="level">
                            <?php echo h($row['std_level']); ?>
                        </span>
                    </td>

                    <td>
                        <?php echo h($row['std_major']); ?>
                    </td>

                    <td class="date">
                        <?php echo h($row['std_date']); ?>
                    </td>

                    <!-- ปุ่มลบ -->
                    <td>
                        <form action="delete.php" method="POST"
                            onsubmit="return confirm('ต้องการลบข้อมูลนี้หรือไม่?')">

                            <input type="hidden" name="id"
                                value="<?php echo (int)$row['id']; ?>">

                            <button type="submit" class="btn-delete">
                                ลบ
                            </button>

                        </form>
                    </td>

                    <!-- ปุ่มแก้ไข -->
                    <td>
                        <a href="edit.php?id=<?php echo (int)$row['id']; ?>">
                            <button class="btn-edit" type="button">
                                แก้ไข
                            </button>
                        </a>
                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" style="text-align:center;padding:25px;">
                        ไม่พบข้อมูลผู้สมัคร
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
