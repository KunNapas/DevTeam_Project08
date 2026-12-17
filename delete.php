
<?php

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

    // ตรวจสอบว่าต้องเป็น POST เท่านั้น
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        die("กรุณาลบข้อมูลผ่านปุ่มลบในหน้ารายชื่อผู้สมัคร");
    }

    // รับ ID
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($id <= 0) {
        die("ไม่พบรหัสผู้สมัคร");
    }

    // ลบข้อมูล
    $stmt = $conn->prepare(
        "DELETE FROM student WHERE id = :id"
    );

    $stmt->execute([
        ':id' => $id
    ]);

    if ($stmt->rowCount() > 0) {

        header("Location: applicants.php?deleted=1");
        exit;

    } else {

        die("ไม่พบข้อมูลที่ต้องการลบ");

    }

} catch (PDOException $e) {

    die("เกิดข้อผิดพลาด: " . $e->getMessage());

}

?>
