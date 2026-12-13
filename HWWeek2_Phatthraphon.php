<!DOCTYPE html>
<html>
<body>

<?php
// 1. กำหนดตัวแปร (ใน PHP ตัวแปรต้องขึ้นต้นด้วยเครื่องหมาย $)
$currentYear = 2026; // ปีปัจจุบัน
$birthYear = 2006;   // ปีเกิด (ลองเปลี่ยนเป็นปีเกิดตได้)

// 2. คำนวณอายุ (ปีปัจจุบัน ลบ ปีเกิด)
$age = $currentYear - $birthYear;

// 3. แสดงผลลัพธ์ออกทางหน้าจอ
echo "ฉันเกิดปี: " . $birthYear . "<br>";
echo "ปีปัจจุบันคือ: " . $currentYear . "<br>";
echo "อายุของฉันคือ: " . $age . " ปี";
?>

</body>
</html>