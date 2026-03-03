<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตัวอย่าง</title>
    <!-- นำเข้าไฟล์ SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>
<body>
    <!-- ส่วนอื่น ๆ ของหน้าเว็บ -->
    
    <!-- ส่วนสคริปต์ SweetAlert2 -->
    <script>
        Swal.fire({
            icon: 'success',
            title: 'แก้ไขข้อมูลเรียบร้อย',
            showConfirmButton: false,
            timer: 2000 // 2 วินาที
        }).then(function() {
            console.log('SweetAlert2 ทำงานได้ถูกต้อง');
            // ลองเพิ่ม window.location ที่นี่ดู
        });
    </script>
</body>
</html>
