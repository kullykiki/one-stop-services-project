# CI/CD Roadmap (Practical)

## Phase 1: Ready for Git (ตอนนี้)

- ใช้ Docker Compose เป็น local standard
- ตั้ง `.gitignore` และไม่เก็บ secrets ลง Git
- เปิด CI baseline จาก `.github/workflows/ci.yml`

## Phase 2: Quality Gate

- เพิ่ม static analysis (PHPStan/Psalm)
- เพิ่ม code style check (PHPCS/PHP-CS-Fixer)
- เพิ่ม smoke test หลัง `docker compose up`

## Phase 3: Secure Delivery

- เพิ่ม build image และ push ไป Container Registry
- deploy ไป staging อัตโนมัติเมื่อ merge `develop`
- deploy ไป production เฉพาะ tag/release + manual approval

## Phase 4: Hardening

- ย้าย password hashing จาก SHA1 เป็น `password_hash`
- เพิ่ม CSRF token ในฟอร์มที่แก้ไขข้อมูล
- ตั้ง security headers และ rate limiting ที่ reverse proxy

## Suggested Branching

- `main` = production
- `develop` = integration/staging
- `feature/*` = feature branches

## Suggested Environments

- `dev` -> `APACHE_SERVER_NAME=localhost`
- `staging` -> `APACHE_SERVER_NAME=staging.example.com`
- `prod` -> `APACHE_SERVER_NAME=app.example.com`
