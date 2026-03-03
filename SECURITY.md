# Security Baseline

เอกสารนี้เป็น baseline ด้านความปลอดภัยก่อนนำโปรเจกต์ขึ้น Git และต่อยอด CI/CD

## 1) สิ่งที่ต้องทำทันที (Critical)

- ใช้ความลับผ่าน environment variables เท่านั้น (`docker/.env`) และห้าม commit ไฟล์นี้
- เปลี่ยนรหัสผ่าน DB ทุก environment ให้ไม่ซ้ำและมีความแข็งแรง
- เปิดใช้งาน branch protection บน `main` (Require PR + Require status checks)
- เปิด secret scanning ของ GitHub repository

## 2) Authentication / Password

สถานะปัจจุบันในโค้ด legacy ยังมีการ hash แบบ `sha1` หลายจุด ควรย้ายเป็น:

- `password_hash($password, PASSWORD_DEFAULT)`
- `password_verify($plain, $hash)`

แนวทาง migration แบบไม่พังระบบ:

1. ตอน login: ถ้า hash เดิมเป็น SHA1 และตรวจผ่าน ให้ rehash ด้วย `password_hash`
2. อัปเดต record เป็น hash ใหม่ทันที
3. ปิดรองรับ SHA1 หลังผู้ใช้ migrate ครบ

## 3) Input/Output hardening

- คงการใช้ prepared statements ทุก query (ห้ามประกอบ SQL ตรงๆ)
- ใส่ validation ฝั่ง server สำหรับ `$_GET`, `$_POST`, `$_FILES`
- Escape output ตอนแสดงผลจากผู้ใช้ด้วย `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`
- จำกัด upload: mime type, extension, max size, และ rename ไฟล์เสมอ

## 4) Production runtime

- `APP_DEBUG=false`
- ปิดการแสดง error บนหน้าเว็บ (`display_errors=Off`) และเก็บ log ที่ server
- จำกัด network exposure (เปิดเฉพาะ port ที่จำเป็น)
- รัน container ด้วย user ที่ไม่ใช่ root (phase ถัดไป)

## 5) Dependency & Supply chain

- แนะนำเพิ่ม `composer.json` + `composer.lock` สำหรับจัดการ dependencies
- อัปเดต package ตามรอบ และสแกนช่องโหว่สม่ำเสมอ
- หลีกเลี่ยงการแก้ไฟล์ใต้ `vendor/` ตรง ๆ

## 6) Git & CI policy

- ใช้ Conventional PR template และ code review อย่างน้อย 1 คน
- CI ต้องผ่านก่อน merge (PHP lint + compose validate + secret scan)
- แยก environment (`dev/staging/prod`) ด้วย secrets และ protected environments
