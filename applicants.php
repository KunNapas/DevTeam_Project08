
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

} catch(PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $e->getMessage());
}

// รับค่าค้นหา
$keyword = $_GET['keyword'] ?? '';
$search_by = $_GET['search_by'] ?? 'std_fullname';

// กำหนดฟิลด์ที่อนุญาตให้ค้นหา
$allowed = [
    'citizen_id',
    'std_fullname',
    'std_level',
    'std_major'
];

if (!in_array($search_by, $allowed)) {
    $search_by = 'std_fullname';
}

// ดึงข้อมูลจากฐานข้อมูล
$sql = "SELECT * FROM student
        WHERE std_fullname IS NOT NULL
        AND TRIM(std_fullname) <> ''";

if ($keyword != '') {
    $sql .= " AND $search_by LIKE :keyword";
}

$sql .= " ORDER BY std_date DESC, id DESC";

$stmt = $conn->prepare($sql);

if ($keyword != '') {
    $stmt->bindValue(':keyword', "%$keyword%");
}

$stmt->execute();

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

/* ตั้งค่าพื้นฐาน */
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
    margin: 0;
}

header p {
    font-size: 13px;
    margin-top: 8px;
    margin-bottom: 0;
}

/* เมนูนำทาง */
.navbar {
    background: #ffffff;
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

/* กล่องเนื้อหา */
.container {
    width: 100%;
    max-width: 1250px;
    margin: 30px auto;
    padding: 0 20px;
}

/* ส่วนหัวรายการและค้นหา */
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

/* ปุ่มต่าง ๆ */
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

.btn-edit:hover {
    background: #2475ad;
}

.btn-delete {
    background: #e74c3c;
    padding: 5px 10px;
}

.btn-delete:hover {
    background: #c0392b;
}

/* ตารางข้อมูล */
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

/* ป้ายระดับชั้น */
.level {
    background: #e4f5fc;
    color: #1685b5;
    padding: 4px 9px;
    border-radius: 12px;
}

/* วันที่สมัคร */
.date {
    color: #888;
    font-size: 11px;
    white-space: nowrap;
}

/* กล่องตาราง */
.table-box {
    overflow-x: auto;
}

/* รองรับหน้าจอมือถือ */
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

<!-- ส่วนหัวเว็บไซต์ -->
<header>
    <h2>🌸 ระบบรับสมัครนักเรียนออนไลน์ 🌸</h2>
    <p>วิทยาลัยฮอร์กวอร์ต</p>
</header>

<!-- เมนูนำทาง -->
<nav class="navbar">

    <a href="index.html">
        หน้าหลัก
    </a>

    <a href="register.php">
        สมัครเรียน
    </a>

    <a href="applicants.php" class="active">
        รายชื่อผู้สมัคร
    </a>

    <a href="summary.php">
        สรุปผล
    </a>

</nav>

<!-- เนื้อหาหลัก -->
<div class="container">

    <div class="header">

        <h2>รายชื่อผู้สมัครเรียนล่าสุด</h2>

        <!-- ค้นหาข้อมูล -->
        <form class="search" method="GET" action="applicants.php">

            <label>ค้นหาด้วย</label>

            <select name="search_by">

                <option value="std_fullname"
                    <?php if($search_by == 'std_fullname') echo 'selected'; ?>>
                    ชื่อ-นามสกุล
                </option>

                <option value="citizen_id"
                    <?php if($search_by == 'citizen_id') echo 'selected'; ?>>
                    เลขประจำตัวประชาชน
                </option>

                <option value="std_level"
                    <?php if($search_by == 'std_level') echo 'selected'; ?>>
                    ระดับชั้น
                </option>

                <option value="std_major"
                    <?php if($search_by == 'std_major') echo 'selected'; ?>>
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

        </form>

        <a href="register.php" class="btn-add">
            + เพิ่มผู้สมัครใหม่
        </a>

    </div>

    <!-- ตารางแสดงข้อมูล -->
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

            <?php if(count($students) > 0): ?>

                <?php foreach($students as $row): ?>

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
                    <td colspan="8" style="text-align:center;">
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
