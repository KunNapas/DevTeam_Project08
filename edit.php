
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

// รับ ID จาก URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("ไม่พบรหัสผู้สมัคร");
}

// ฟังก์ชันป้องกัน HTML
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$message = "";
$msgType = "";

// ดึงข้อมูลผู้สมัคร
$stmt = $conn->prepare("SELECT * FROM student WHERE id = :id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("ไม่พบข้อมูลผู้สมัคร");
}

// เมื่อกดบันทึกการแก้ไข
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $citizen_id = preg_replace('/[^0-9]/', '', $_POST['citizen_id'] ?? '');
    $std_title = trim($_POST['std_title'] ?? '');
    $std_fullname = trim($_POST['std_fullname'] ?? '');
    $std_level = trim($_POST['std_level'] ?? '');
    $std_major = trim($_POST['std_major'] ?? '');
    $std_date = $_POST['std_date'] ?? '';

    if (strlen($citizen_id) !== 13) {

        $message = "กรุณากรอกเลขประจำตัวประชาชนให้ครบ 13 หลัก";
        $msgType = "error";

    } elseif (
        empty($std_title) ||
        empty($std_fullname) ||
        empty($std_level) ||
        empty($std_major) ||
        empty($std_date)
    ) {

        $message = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
        $msgType = "error";

    } else {

        $date = DateTime::createFromFormat('Y-m-d\TH:i', $std_date);

        if (!$date) {
            $message = "รูปแบบวันที่ไม่ถูกต้อง";
            $msgType = "error";
        } else {

            $std_date = $date->format('Y-m-d H:i:s');

            try {

                $sql = "UPDATE student SET
                        citizen_id = :citizen_id,
                        std_title = :std_title,
                        std_fullname = :std_fullname,
                        std_level = :std_level,
                        std_major = :std_major,
                        std_date = :std_date
                        WHERE id = :id";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ':citizen_id' => $citizen_id,
                    ':std_title' => $std_title,
                    ':std_fullname' => $std_fullname,
                    ':std_level' => $std_level,
                    ':std_major' => $std_major,
                    ':std_date' => $std_date,
                    ':id' => $id
                ]);

                header("Location: applicants.php?updated=1");
                exit;

            } catch(PDOException $e) {

                $message = "เกิดข้อผิดพลาดในการแก้ไขข้อมูล";
                $msgType = "error";

            }
        }
    }

    // เก็บข้อมูลที่กรอกไว้ หากมีข้อผิดพลาด
    $student['citizen_id'] = $citizen_id;
    $student['std_title'] = $std_title;
    $student['std_fullname'] = $std_fullname;
    $student['std_level'] = $std_level;
    $student['std_major'] = $std_major;
    $student['std_date'] = $std_date;
}

// แปลงวันที่สำหรับช่อง datetime-local
$default_date = !empty($student['std_date'])
    ? date('Y-m-d\TH:i', strtotime($student['std_date']))
    : date('Y-m-d\TH:i');

?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>แก้ไขข้อมูลผู้สมัคร</title>

<style>

* {
    box-sizing: border-box;
}

body {
    font-family: Tahoma, sans-serif;
    background: #fff;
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

/* กล่องฟอร์ม */
.container {
    max-width: 700px;
    margin: 35px auto;
    padding: 0 20px;
}

.form-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(230,150,190,0.15);
    border: 1px solid #f5e4ef;
}

.form-title {
    text-align: center;
    color: #a078c5;
    margin-top: 0;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #888;
    font-size: 13px;
    margin-bottom: 25px;
}

/* ช่องกรอกข้อมูล */
.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    color: #555;
}

input, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-family: Tahoma;
    font-size: 14px;
    outline: none;
}

input:focus, select:focus {
    border-color: #d88bc0;
    box-shadow: 0 0 0 3px rgba(216,139,192,0.12);
}

/* ปุ่ม */
.buttons {
    display: flex;
    gap: 10px;
    margin-top: 25px;
}

button, .btn-back {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 8px;
    text-align: center;
    text-decoration: none;
    font-family: Tahoma;
    font-size: 14px;
    cursor: pointer;
}

.btn-save {
    background: linear-gradient(120deg, #ff8fba, #a78bfa);
    color: white;
}

.btn-save:hover {
    opacity: 0.85;
}

.btn-back {
    background: #eee;
    color: #666;
}

.btn-back:hover {
    background: #ddd;
}

/* แจ้งเตือน */
.alert {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
}

.alert-error {
    background: #ffe8e8;
    color: #c0392b;
}

@media(max-width: 600px) {
    .navbar {
        gap: 5px;
    }

    .navbar a {
        font-size: 12px;
        padding: 8px 10px;
    }

    .form-card {
        padding: 20px;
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
    <a href="applicants.php" class="active">รายชื่อผู้สมัคร</a>
    <a href="summary.php">สรุปผล</a>
</nav>

<!-- ฟอร์มแก้ไข -->
<div class="container">

    <div class="form-card">

        <h2 class="form-title">แก้ไขข้อมูลผู้สมัคร</h2>

        <p class="subtitle">
            กรุณาตรวจสอบและแก้ไขข้อมูลให้ถูกต้อง
        </p>

        <?php if (!empty($message)): ?>
            <div class="alert alert-error">
                <?php echo h($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?php echo $id; ?>">

            <div class="form-group">
                <label>เลขประจำตัวประชาชน</label>
                <input
                    type="text"
                    name="citizen_id"
                    maxlength="13"
                    value="<?php echo h($student['citizen_id']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>คำนำหน้า</label>
                <select name="std_title" required>
                    <option value="">-- เลือกคำนำหน้า --</option>

                    <?php
                    $titles = ['นาย', 'นางสาว', 'เด็กชาย', 'เด็กหญิง'];

                    foreach ($titles as $title):
                    ?>
                        <option value="<?php echo h($title); ?>"
                            <?php echo $student['std_title'] == $title ? 'selected' : ''; ?>>
                            <?php echo h($title); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>ชื่อ-นามสกุล</label>
                <input
                    type="text"
                    name="std_fullname"
                    maxlength="50"
                    value="<?php echo h($student['std_fullname']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>ระดับชั้น</label>
                <select name="std_level" required>
                    <option value="">-- เลือกระดับชั้น --</option>

                    <option value="ปวช."
                        <?php echo $student['std_level'] == 'ปวช.' ? 'selected' : ''; ?>>
                        ปวช.
                    </option>

                    <option value="ปวส."
                        <?php echo $student['std_level'] == 'ปวส.' ? 'selected' : ''; ?>>
                        ปวส.
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label>สาขาวิชา</label>
                <select name="std_major" required>
                    <option value="">-- เลือกสาขาวิชา --</option>

                    <?php
                    $majors = [
                        'เทคโนโลยีสารสนเทศ',
                        'คอมพิวเตอร์ธุรกิจ',
                        'เทคโนโลยีธุรกิจดิจิทัล',
                        'การบัญชี',
                        'การตลาด'
                    ];

                    foreach ($majors as $major):
                    ?>
                        <option value="<?php echo h($major); ?>"
                            <?php echo $student['std_major'] == $major ? 'selected' : ''; ?>>
                            <?php echo h($major); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>วันที่สมัคร</label>
                <input
                    type="datetime-local"
                    name="std_date"
                    value="<?php echo h($default_date); ?>"
                    required
                >
            </div>

            <div class="buttons">

                <button type="submit" class="btn-save">
                    บันทึกการแก้ไข
                </button>

                <a href="applicants.php" class="btn-back">
                    ยกเลิก
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
