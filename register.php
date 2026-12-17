<?php
// ตั้งค่าการเชื่อมต่อฐานข้อมูล (ปรับตามเครื่องของคุณ)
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

// เมื่อมีการกดปุ่ม "บันทึกข้อมูลการสมัคร"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ตัดเครื่องหมายขีด (-) ออกจากเลขบัตรประชาชนก่อนบันทึกลง varchar(13)
    $citizen_id   = preg_replace('/[^0-9]/', '', $_POST['citizen_id'] ?? '');
    $std_title    = trim($_POST['std_title'] ?? '');
    $std_fullname = trim($_POST['std_fullname'] ?? '');
    $std_level    = trim($_POST['std_level'] ?? '');
    $std_major    = trim($_POST['std_major'] ?? '');
    $std_date     = !empty($_POST['std_date']) ? date('Y-m-d H:i:s', strtotime($_POST['std_date'])) : date('Y-m-d H:i:s');

    if (strlen($citizen_id) !== 13) {
        $message = "กรุณากรอกเลขประจำตัวประชาชนให้ครบ 13 หลัก (เฉพาะตัวเลข)";
        $msgType = "error";
    } elseif (empty($std_title) || empty($std_fullname) || empty($std_level) || empty($std_major)) {
        $message = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
        $msgType = "error";
    } else {
        // ใช้ Prepared Statement เพื่อความปลอดภัย
        $stmt = $conn->prepare("INSERT INTO student (citizen_id, std_title, std_fullname, std_level, std_major, std_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $citizen_id, $std_title, $std_fullname, $std_level, $std_major, $std_date);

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

// เวลาปัจจุบันสำหรับใส่เป็นค่าเริ่มต้นในช่องวันที่สมัคร
$default_date = date('Y-m-d\TH:i');
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบรับสมัครนักเรียนออนไลน์ - วิทยาลัยอาชีวศึกษาสิงห์บุรี</title>
    <div class="status-badge">
            <span class="status-dot"></span> เปิดรับสมัครประจำปีการศึกษา 2569
        </div>
    <!-- Google Fonts: Kanit -->
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* ป้ายสถานะเปิดรับสมัครพร้อมไฟกะพริบ */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 400;
            margin-top: 12px;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.35);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background-color: #4ade80;
            border-radius: 50%;
            box-shadow: 0 0 8px #4ade80;
            animation: pulseDot 1.5s infinite;
        }

        @keyframes pulseDot {
            0% { transform: scale(0.95); opacity: 0.8; }
            50% { transform: scale(1.25); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.8; }
        }

        /* เอฟเฟกต์ตอนเอาเมาส์ชี้การ์ดฟอร์ม */
        .form-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .form-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.12);
        }

        /* ส่วนท้ายเว็บ (Footer) */
        .site-footer {
            text-align: center;
            margin-top: 35px;
            color: #64748b;
            font-size: 0.88rem;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Kanit', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e0f2fe 0%, #f3e8ff 50%, #ffedd5 100%);
            color: #1e293b;
            padding-bottom: 50px;
        }

        /* Header ด้านบนแบบ Gradient สดใส */
        .site-header {
            background: linear-gradient(90deg, #0284c7 0%, #4f46e5 50%, #9333ea 100%);
            color: #ffffff;
            text-align: center;
            padding: 28px 20px 22px;
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.25);
        }

        .site-header h1 {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .site-header p {
            font-size: 1rem;
            font-weight: 300;
            opacity: 0.95;
        }

        /* เมนูนำทาง (Navbar) */
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            display: flex;
            justify-content: center;
            gap: 12px;
            padding: 12px 16px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            margin-bottom: 35px;
            flex-wrap: wrap;
        }

        .navbar a {
            text-decoration: none;
            color: #475569;
            font-weight: 500;
            padding: 8px 20px;
            border-radius: 999px;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .navbar a:hover {
            background: #eef2ff;
            color: #4f46e5;
            transform: translateY(-1px);
        }

        .navbar a.active {
            background: linear-gradient(90deg, #0ea5e9, #6366f1);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35);
        }

        /* กล่องฟอร์มสมัคร */
        .form-container {
            max-width: 680px;
            margin: 0 auto;
            padding: 0 18px;
        }

        .form-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 36px 40px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.8);
            position: relative;
            overflow: hidden;
        }

        /* แถบสีรุ้งด้านบนการ์ด */
        .form-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 7px;
            background: linear-gradient(90deg, #06b6d4, #3b82f6, #8b5cf6, #ec4899, #f59e0b);
        }

        .form-title {
            text-align: center;
            font-size: 1.65rem;
            font-weight: 600;
            background: linear-gradient(90deg, #0284c7, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 6px;
        }

        .form-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 0.92rem;
            margin-bottom: 26px;
        }

        /* แจ้งเตือนสำเร็จ / ผิดพลาด */
        .alert {
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 22px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: fadeIn 0.3s ease;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ช่องกรอกข้อมูล */
        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 16px;
        }

        label {
            display: block;
            font-weight: 500;
            color: #334155;
            margin-bottom: 8px;
            font-size: 0.96rem;
        }

        label i {
            color: #6366f1;
            margin-right: 6px;
            width: 16px;
            text-align: center;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 1rem;
            color: #1e293b;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }

        .hint {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 5px;
        }

        /* ปุ่มบันทึกข้อมูล */
        .btn-submit {
            width: 100%;
            margin-top: 12px;
            padding: 15px;
            font-size: 1.08rem;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(90deg, #0ea5e9 0%, #6366f1 55%, #ec4899 100%);
            background-size: 200% auto;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.35);
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-submit:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(236, 72, 153, 0.35);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* รองรับหน้าจอมือถือ */
        @media (max-width: 576px) {
            .form-card {
                padding: 28px 22px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .site-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- ส่วนหัวเว็บ -->
    <header class="site-header">
        <h1><i class="fa-solid fa-graduation-cap"></i> ระบบรับสมัครนักเรียนออนไลน์</h1>
        <p>วิทยาลัยอาชีวศึกษาสิงห์บุรี</p>
    </header>

    <!-- เมนูนำทาง -->
    <nav class="navbar">
        <a href="register.php" class="active"><i class="fa-solid fa-pen-to-square"></i> สมัครเรียน</a>
        <a href="list.php"><i class="fa-solid fa-users"></i> รายชื่อผู้สมัคร</a>
        <a href="summary.php"><i class="fa-solid fa-chart-pie"></i> สรุปผล</a>
    </nav>

    <!-- ฟอร์มสมัครเข้าเรียน -->
    <main class="form-container">
        <div class="form-card">
            <h2 class="form-title">ฟอร์มสมัครเข้าเรียน</h2>
            <p class="form-subtitle">กรุณากรอกข้อมูลให้ครบถ้วนและตรวจสอบความถูกต้องก่อนกดบันทึก</p>

            <?php if (!empty($message)): ?>
                <div class="alert <?php echo $msgType === 'success' ? 'alert-success' : 'alert-error'; ?>">
                    <i class="fa-solid <?php echo $msgType === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                    <span><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST" autocomplete="off">
                <!-- เลขประจำตัวประชาชน -->
                <div class="form-group">
                    <label for="citizen_id"><i class="fa-solid fa-id-card"></i> เลขประจำตัวประชาชน (13 หลัก)</label>
                    <input type="text" id="citizen_id" name="citizen_id" class="form-control"
                           placeholder="X-XXXX-XXXXX-XX-X" maxlength="17" required>
                    <div class="hint">กรอกเฉพาะตัวเลข ระบบจะใส่ขีดให้อัตโนมัติ</div>
                </div>

                <!-- คำนำหน้า และ ชื่อ-นามสกุล -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="std_title"><i class="fa-solid fa-user-tag"></i> คำนำหน้า</label>
                        <select id="std_title" name="std_title" class="form-control" required>
                            <option value="">-- เลือก --</option>
                            <option value="นาย">นาย</option>
                            <option value="นางสาว">นางสาว</option>
                            <option value="เด็กชาย">เด็กชาย</option>
                            <option value="เด็กหญิง">เด็กหญิง</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="std_fullname"><i class="fa-solid fa-user"></i> ชื่อ-นามสกุล</label>
                        <input type="text" id="std_fullname" name="std_fullname" class="form-control"
                               placeholder="กรุณาระบุชื่อ-สกุล" maxlength="50" required>
                    </div>
                </div>

                <!-- ระดับการศึกษา -->
                <div class="form-group">
                    <label for="std_level"><i class="fa-solid fa-layer-group"></i> ระดับการศึกษาที่ต้องการสมัคร</label>
                    <select id="std_level" name="std_level" class="form-control" required>
                        <option value="">-- กรุณาเลือกระดับการศึกษา --</option>
                        <option value="ปวช.">ปวช. (ประกาศนียบัตรวิชาชีพ)</option>
                        <option value="ปวส.">ปวส. (ประกาศนียบัตรวิชาชีพชั้นสูง)</option>
                    </select>
                </div>

                <!-- สาขาวิชาที่สมัคร -->
                <div class="form-group">
                    <label for="std_major"><i class="fa-solid fa-book-open"></i> สาขาวิชาที่สมัคร</label>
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
                    <label for="std_date"><i class="fa-solid fa-calendar-days"></i> วันที่สมัคร</label>
                    <input type="datetime-local" id="std_date" name="std_date" class="form-control"
                           value="<?php echo $default_date; ?>" required>
                </div>

                <!-- ปุ่มบันทึก -->
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-paper-plane"></i> บันทึกข้อมูลการสมัคร
                </button>
            </form>
        </div>
    </main>

    <!-- สคริปต์ช่วยใส่ขีด (-) ในช่องเลขประจำตัวประชาชนอัตโนมัติ -->
    <script>
        const citizenInput = document.getElementById('citizen_id');
        citizenInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '').substring(0, 13);
            let formatted = '';
            if (value.length > 0) formatted += value.substring(0, 1);
            if (value.length > 1) formatted += '-' + value.substring(1, 5);
            if (value.length > 5) formatted += '-' + value.substring(5, 10);
            if (value.length > 10) formatted += '-' + value.substring(10, 12);
            if (value.length > 12) formatted += '-' + value.substring(12, 13);
            e.target.value = formatted;
        });
    </script>

</body>
</html>