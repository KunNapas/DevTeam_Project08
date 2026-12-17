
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

* {
    box-sizing: border-box;
}

body {
    font-family: Tahoma, sans-serif;
    background: white;
    margin: 0;
    padding: 20px;
    color: #444;
}

.container {
    width: 100%;
    max-width: 1250px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 2px solid #d5eaf0;
    padding-bottom: 15px;
}

h2 {
    font-size: 20px;
    margin: 0;
    color: #34495e;
}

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

button {
    border: none;
    padding: 9px 15px;
    border-radius: 5px;
    cursor: pointer;
    color: white;
}

.btn-search {
    background: #2980b9;
}

.btn-add {
    background: #27ae60;
    text-decoration: none;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    font-size: 13px;
}

.btn-edit {
    background: #3498db;
    padding: 5px 10px;
}

.btn-delete {
    background: #e74c3c;
    padding: 5px 10px;
}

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
    color: #da5c5c;
    font-size: 11px;
    white-space: nowrap;
}

.table-box {
    overflow-x: auto;
}

@media(max-width: 700px) {
    body {
        padding: 10px;
    }

    .search input {
        width: 140px;
    }
    nav a {
        display: inline-block;
        margin: 5px 8px;
        font-size: 13px;
    }
}

</style>
</head>

<body>

<div class="container">

    <div class="header">

        <nav>
        <a href="index.html">หน้าหลัก</a>
        <a href="register.php">สมัครเรียน</a>
        <a href="applicants.php">รายชื่อผู้สมัคร</a>
        <a href="summary.php">สรุปผล</a>
        </nav>
        <br>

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

            <input type="text"
                name="keyword"
                placeholder="พิมพ์คำค้นหา"
                value="<?php echo h($keyword); ?>">

            <button class="btn-search" type="submit">
                ค้นหา
            </button>

        </form>

        <a href="add.php" class="btn-add">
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
                        <a href="delete.php?id=<?php echo (int)$row['id']; ?>"
                        onclick="return confirm('ต้องการลบข้อมูลนี้หรือไม่?')">
                            <button class="btn-delete">ลบ</button>
                        </a>
                    </td>

                    <td>
                        <a href="edit.php?id=<?php echo (int)$row['id']; ?>">
                            <button class="btn-edit">แก้ไข</button>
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