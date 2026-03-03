# Report App (XAMPP -> Docker)

โปรเจกต์นี้ถูกเตรียมโครงสร้าง Docker แบบแยกโฟลเดอร์ เพื่อให้ดูง่ายและ push ขึ้น Git ได้สะดวก

## โครงสร้างที่เพิ่ม

- `docker/docker-compose.yml` : จัดการ service `web` + `db`
- `docker/php/Dockerfile` : image PHP + Apache
- `docker/php/php.ini` : ค่า PHP พื้นฐาน
- `docker/apache/000-default.conf` : Apache vhost
- `docker/initdb/` : วางไฟล์ `.sql` สำหรับ import ครั้งแรก
- `docker/.env.example` : ตัวอย่างตัวแปรแวดล้อม

## เริ่มใช้งาน

1) คัดลอกไฟล์ env

```bash
cp docker/.env.example docker/.env
```

ตั้งค่า `APACHE_SERVER_NAME` ใน `docker/.env` ตาม environment:

- dev: `APACHE_SERVER_NAME=localhost`
- staging: `APACHE_SERVER_NAME=staging.example.com`
- prod: `APACHE_SERVER_NAME=app.example.com`

ตั้งค่า `APP_DEBUG` ให้เหมาะกับ environment:

- dev: `APP_DEBUG=true`
- staging/prod: `APP_DEBUG=false`

2) ฐานข้อมูลอ้างอิงจากโฟลเดอร์ `../Dump20260302` (เทียบกับโฟลเดอร์โปรเจกต์)

```bash
cp ../Dump20260302/*.sql docker/initdb/
```

หากต้องการรีเฟรชจาก dump ชุดล่าสุด ให้รันคำสั่งเดิมซ้ำ

3) สตาร์ตระบบ

```bash
docker compose --env-file docker/.env -f docker/docker-compose.yml up -d --build
```

### โหมด Remote DB (แนะนำสำหรับ dev บน server จริง)

กรณี app รันใน Docker แต่ใช้ฐานข้อมูลแยกที่ `172.16.1.59`

1) สร้าง env สำหรับ remote

```bash
cp docker/.env.remote.example docker/.env.remote
```

2) แก้ค่า `DB_PASS` ใน `docker/.env.remote` (ห้าม commit)

3) สตาร์ตเฉพาะ web container

```bash
docker compose --env-file docker/.env.remote -f docker/docker-compose.app.yml up -d --build
```

4) หยุดระบบ

```bash
docker compose --env-file docker/.env.remote -f docker/docker-compose.app.yml down
```

4) เปิดเว็บ

- App: http://localhost:8080
- MySQL host สำหรับเครื่อง local: `127.0.0.1`, port `3307`

## หยุดระบบ

```bash
docker compose --env-file docker/.env -f docker/docker-compose.yml down
```

ถ้าต้องการลบข้อมูล DB volume ด้วย:

```bash
docker compose --env-file docker/.env -f docker/docker-compose.yml down -v
```

## หมายเหตุสำคัญ

- ไฟล์ `condb.php` ถูกปรับให้รองรับ env แล้ว โดยมีค่า default แบบ XAMPP (`localhost`, `root`, รหัสผ่านว่าง, db=`report`) จึงยังใช้เดิมได้
- เมื่อรันผ่าน Docker จะใช้ค่า env (`DB_HOST=db`, `DB_USER=report_user`, `DB_PASS=report_pass`) อัตโนมัติ
- ไฟล์ SQL ใน `docker/initdb/` จะถูก import เฉพาะตอนสร้าง DB ครั้งแรกเท่านั้น (ถ้าเคยรันแล้วให้ใช้ `down -v` ก่อน)

## Security & CI/CD

- CI baseline อยู่ที่ `.github/workflows/ci.yml` (PHP lint + Docker Compose validate + secret scan)
- ดู baseline ความปลอดภัยได้ที่ `SECURITY.md`
- ดู roadmap การทำ CI/CD ต่อได้ที่ `docs/CICD_ROADMAP.md`

## ข้อควรระวังสำคัญ (Credentials)

- อย่าเก็บรหัสผ่าน SFTP/DB จริงใน Git หรือในไฟล์ตัวอย่าง `.env.*.example`
- แนะนำเปลี่ยนเป็น SSH key สำหรับ SFTP และ rotate password เดิม
- จำกัดสิทธิ์ DB account ให้เฉพาะฐาน `ams-new` และสิทธิ์เท่าที่จำเป็น
