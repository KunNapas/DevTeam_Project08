
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "admission_db";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $conn->connect_error);
}

$message = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $citizen_id = preg_replace('/[^0-9]/', '', $_POST['citizen_id'] ?? '');
    $std_title = trim($_POST['std_title'] ?? '');
    $std_fullname = trim($_POST['std_fullname'] ?? '');
    $std_level = trim($_POST['std_level'] ?? '');
    $std_major = trim($_POST['std_major'] ?? '');

    $std_date = !empty($_POST['std_date'])
        ? date('Y-m-d H:i:s', strtotime($_POST['std_date']))
        : date('Y-m-d H:i:s');

    if (strlen($citizen_id) !== 13) {
        $message = "กรุณากรอกเลขประจำตัวประชาชนให้ครบ 13 หลัก";
        $msgType = "error";

    } elseif (
        empty($std_title) ||
        empty($std_fullname) ||
        empty($std_level) ||
        empty($std_major)
    ) {
        $message = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
        $msgType = "error";

    } else {

        $stmt = $conn->prepare("
            INSERT INTO student
            (citizen_id, std_title, std_fullname, std_level, std_major, std_date)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssss",
            $citizen_id,
            $std_title,
            $std_fullname,
            $std_level,
            $std_major,
            $std_date
        );

        if ($stmt->execute()) {
            $message = "บันทึกข้อมูลการสมัครเรียบร้อยแล้ว! ยินดีต้อนรับคุณ {$std_title}{$std_fullname}";
            $msgType = "success";
        } else {
            $message = "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $stmt->error;
            $msgType = "error";
        }

        $stmt->close();
    }
}

$default_date = date('Y-m-d\TH:i');
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>สมัครเรียน - ระบบรับสมัครนักเรียนออนไลน์</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
    color: #62566c;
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

/* สถานะเปิดรับสมัคร */

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.22);
    color: white;
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 13px;
    margin-top: 12px;
    border: 1px solid rgba(255,255,255,0.4);
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #4ade80;
    border-radius: 50%;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    50% {
        opacity: 0.5;
        transform: scale(1.3);
    }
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

/* กล่องฟอร์ม */

.form-container {
    max-width: 720px;
    margin: 35px auto;
    padding: 0 18px;
}

.form-card {
    background: white;
    border: 2px solid #f5cce0;
    border-radius: 22px;
    padding: 35px 40px;
    box-shadow: 0 8px 25px rgba(230,150,190,0.15);
    position: relative;
    overflow: hidden;
    transition: 0.3s;
}

.form-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(230,150,190,0.2);
}

/* แถบสีด้านบน */

.form-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: linear-gradient(90deg, #ff8fba, #a78bfa, #8dcdf5);
}

/* หัวข้อฟอร์ม */

.form-title {
    text-align: center;
    color: #e879ad;
    font-size: 23px;
    font-weight: 600;
    margin-bottom: 7px;
}

.form-subtitle {
    text-align: center;
    color: #888;
    font-size: 13px;
    margin-bottom: 28px;
}

/* แจ้งเตือน */

.alert {
    padding: 13px 16px;
    border-radius: 13px;
    margin-bottom: 22px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #e9fff4;
    color: #16845c;
    border: 1px solid #a7ebce;
}

.alert-error {
    background: #fff0f2;
    color: #d34d70;
    border: 1px solid #ffc5d2;
}

/* ช่องกรอกข้อมูล */

.form-group {
    margin-bottom: 19px;
}

.form-row {
    display: grid;
    grid-template-columns: 160px 1fr;
    gap: 16px;
}

label {
    display: block;
    font-weight: 500;
    color: #62566c;
    margin-bottom: 8px;
    font-size: 14px;
}

label i {
    color: #e879ad;
    margin-right: 6px;
    width: 16px;
    text-align: center;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    font-family: 'Prompt', sans-serif;
    font-size: 14px;
    color: #62566c;
    background: #fff8fb;
    border: 1.5px solid #f3c9dd;
    border-radius: 12px;
    outline: none;
    transition: 0.3s;
}

.form-control::placeholder {
    color: #c0a9b8;
}

.form-control:focus {
    background: white;
    border-color: #e879ad;
    box-shadow: 0 0 0 4px rgba(232,121,173,0.12);
}

.hint {
    font-size: 12px;
    color: #ad8ba9;
    margin-top: 5px;
}

/* ปุ่มบันทึก */

.btn-submit {
    width: 100%;
    margin-top: 12px;
    padding: 14px;
    font-family: 'Prompt', sans-serif;
    font-size: 16px;
    font-weight: 600;
    color: white;
    background: linear-gradient(120deg, #ff8fba, #a78bfa);
    border: none;
    border-radius: 14px;
    cursor: pointer;
    box-shadow: 0 6px 16px rgba(230,150,190,0.25);
    transition: 0.3s;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
}

.btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(230,150,190,0.35);
    opacity: 0.95;
}

.btn-submit:active {
    transform: translateY(0);
}

/* Footer */

footer {
    text-align: center;
    padding: 20px;
    color: #ad8ba9;
    font-size: 13px;
    margin-top: 20px;
}

/* รองรับมือถือ */

@media(max-width: 600px) {

    .form-card {
        padding: 28px 20px;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    nav a {
        margin: 4px;
        font-size: 13px;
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

    <div class="status-badge">
        <span class="status-dot"></span>
        เปิดรับสมัครนักเรียน
    </div>
</header>

<!-- เมนูนำทาง -->

<nav>
    <a href="index.html">หน้าหลัก</a>
    <a href="register.php" class="active">สมัครเรียน</a>
    <a href="applicants.php">รายชื่อผู้สมัคร</a>
    <a href="dashboard.php">สรุปผล</a>
</nav>

<!-- ฟอร์มสมัครเรียน -->

<main class="form-container">

    <div class="form-card">

        <h2 class="form-title">🌷 ฟอร์มสมัครเข้าเรียน 🌷</h2>

        <p class="form-subtitle">
            กรุณากรอกข้อมูลให้ครบถ้วนและตรวจสอบความถูกต้องก่อนกดบันทึก
        </p>

        <?php if (!empty($message)): ?>

            <div class="alert <?php echo $msgType === 'success' ? 'alert-success' : 'alert-error'; ?>">

                <i class="fa-solid <?php echo $msgType === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>

                <span><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></span>

            </div>

        <?php endif; ?>

        <form action="" method="POST" autocomplete="off">

            <!-- เลขประจำตัวประชาชน -->

            <div class="form-group">

                <label for="citizen_id">
                    <i class="fa-solid fa-id-card"></i>
                    เลขประจำตัวประชาชน (13 หลัก)
                </label>

                <input
                    type="text"
                    id="citizen_id"
                    name="citizen_id"
                    class="form-control"
                    placeholder="X-XXXX-XXXXX-XX-X"
                    maxlength="17"
                    inputmode="numeric"
                    required
                >

                <div class="hint">
                    กรอกเฉพาะตัวเลข ระบบจะใส่ขีดให้อัตโนมัติ
                </div>

            </div>

            <!-- คำนำหน้าและชื่อ -->

            <div class="form-row">

                <div class="form-group">

                    <label for="std_title">
                        <i class="fa-solid fa-user-tag"></i>
                        คำนำหน้า
                    </label>

                    <select id="std_title" name="std_title" class="form-control" required>

                        <option value="">-- เลือก --</option>
                        <option value="นาย">นาย</option>
                        <option value="นางสาว">นางสาว</option>
                        <option value="เด็กชาย">เด็กชาย</option>
                        <option value="เด็กหญิง">เด็กหญิง</option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="std_fullname">
                        <i class="fa-solid fa-user"></i>
                        ชื่อ-นามสกุล
                    </label>

                    <input
                        type="text"
                        id="std_fullname"
                        name="std_fullname"
                        class="form-control"
                        placeholder="กรุณาระบุชื่อ-สกุล"
                        maxlength="50"
                        required
                    >

                </div>

            </div>

            <!-- ระดับการศึกษา -->

            <div class="form-group">

                <label for="std_level">
                    <i class="fa-solid fa-layer-group"></i>
                    ระดับการศึกษาที่ต้องการสมัคร
                </label>

                <select id="std_level" name="std_level" class="form-control" required>

                    <option value="">-- กรุณาเลือกระดับการศึกษา --</option>
                    <option value="ปวช.">ปวช. (ประกาศนียบัตรวิชาชีพ)</option>
                    <option value="ปวส.">ปวส. (ประกาศนียบัตรวิชาชีพชั้นสูง)</option>

                </select>

            </div>

            <!-- สาขาวิชา -->

            <div class="form-group">

                <label for="std_major">
                    <i class="fa-solid fa-book-open"></i>
                    สาขาวิชาที่สมัคร
                </label>

                <select id="std_major" name="std_major" class="form-control" required>

                    <option value="">-- กรุณาเลือกสาขาวิชา --</option>
                    <option value="เทคโนโลยีสารสนเทศ">เทคโนโลยีสารสนเทศ</option>
                    <option value="คอมพิวเตอร์ธุรกิจ">คอมพิวเตอร์ธุรกิจ</option>
                    <option value="เทคโนโลยีธุรกิจดิจิทัล">เทคโนโลยีธุรกิจดิจิทัล</option>
                    <option value="การบัญชี">การบัญชี</option>
                    <option value="การตลาด">การตลาด</option>

                </select>

            </div>

            <!-- วันที่สมัคร -->

            <div class="form-group">

                <label for="std_date">
                    <i class="fa-solid fa-calendar-days"></i>
                    วันที่สมัคร
                </label>

                <input
                    type="datetime-local"
                    id="std_date"
                    name="std_date"
                    class="form-control"
                    value="<?php echo $default_date; ?>"
                    required
                >

            </div>

            <!-- ปุ่มบันทึก -->

            <button type="submit" class="btn-submit">

                <i class="fa-solid fa-paper-plane"></i>
                บันทึกข้อมูลการสมัคร

            </button>

        </form>

    </div>

</main>

<!-- Footer -->

<footer>
    💗 © 2026 ระบบรับสมัครนักเรียนออนไลน์
    <br>
    วิทยาลัยฮอร์กวอร์ต
</footer>

<!-- จัดรูปแบบเลขบัตรประชาชน -->

<script>

const citizenInput = document.getElementById('citizen_id');

citizenInput.addEventListener('input', function(e) {

    let value = e.target.value.replace(/\D/g, '').substring(0, 13);

    let formatted = '';

    if (value.length > 0)
        formatted += value.substring(0, 1);

    if (value.length > 1)
        formatted += '-' + value.substring(1, 5);

    if (value.length > 5)
        formatted += '-' + value.substring(5, 10);

    if (value.length > 10)
        formatted += '-' + value.substring(10, 12);

    if (value.length > 12)
        formatted += '-' + value.substring(12, 13);

    e.target.value = formatted;

});

</script>

</body>
</html>

<?php
$conn->close();
?>
