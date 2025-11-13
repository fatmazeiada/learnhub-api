# LearnHub API (PHP + MySQL)

## Files
- `config.php` — DB connection, CORS, helpers.
- `db.sql` — schema + seed courses.
- `register.php`, `login.php`, `logout.php`, `me.php` — auth endpoints.
- `courses.php` — list/search courses or `?id=ID` for details.
- `enroll.php`, `enrollments.php`, `progress.php` — enrollment & progress.
- `contact.php` — contact form endpoint.
- `health.php` — quick health check.

## Quick Start (Local on XAMPP/Laragon)
1. Create a MySQL database named `learnhub`.
2. Import `db.sql` via phpMyAdmin.
3. Put this folder as `htdocs/api/learnhub-api` (or any path served by Apache).
4. Edit DB credentials in `config.php` if needed.
5. Test: `http://localhost/learnhub-api/health.php` should return `{ "status": "ok" }`.

## Example Requests
- Register:
  `POST /register.php` body: `{"name":"Fatma","email":"a@b.com","password":"123456"}`
- Login:
  `POST /login.php` body: `{"email":"a@b.com","password":"123456"}` -> returns `token`
- Get courses:
  `GET /courses.php` or `/courses.php?q=python&category=data-science`
- Enroll:
  `POST /enroll.php` with header `Authorization: Bearer <token>` body: `{"course_id":1}`
- My enrollments:
  `GET /enrollments.php` with `Authorization` header
- Update progress:
  `POST /progress.php` with `Authorization` header body: `{"course_id":1,"progress":40}`
- Contact:
  `POST /contact.php` body: `{"name":"..","email":"..","message":".."}`



🧾 ملخص المشروع

المشروع ده عبارة عن نظام تعليمي إلكتروني (E-Learning Platform API) اسمه LearnHub،
بيوفر واجهات برمجية (APIs) لإدارة المستخدمين والكورسات والتقدم الدراسي.

يقدر المستخدم يسجل حساب جديد، ويسجل دخوله، ويشوف الكورسات المتاحة،
ويسجّل في أي كورس، ويتابع نسبة تقدمه فيه.
كمان فيه نموذج تواصل (Contact Form) ومجموعة ملفات لفحص وتشغيل النظام بسهولة.

المشروع معمول بلغة PHP مع قاعدة بيانات MySQL،
وبيُستخدم غالبًا كـ Backend لموقع أو تطبيق تعليم إلكتروني (Front-End منفصل).

  

In production, change `ALLOWED_ORIGIN` in `config.php` to your site domain.
