# 📘 DATABASE BACKEND

## SISTEM MANAJEMEN E-SPORT SEKOLAH

_(Free Fire & Mobile Legends)_


## 🎯 TUJUAN SISTEM

-   Manajemen anggota e-sport sekolah secara resmi
-   Transparan untuk pembina
-   Aman (role-based access)
-   Mudah dikembangkan


# 🔐 ROLE PENGGUNA & HAK AKSES

## 1️⃣ Anggota (Player)

**Akses:**

-   Login
-   Melihat profil sendiri
-   Melihat roster tim
-   Melihat jadwal event
-   Melihat pengumuman
-   Melihat prestasi

❌ Tidak bisa:

-   Mengubah data orang lain
-   Menghapus data
-   Mengelola event


## 2️⃣ Pengurus

**Akses:**

-   Semua akses Anggota
-   CRUD data anggota
-   Input absensi
-   Input event & hasil
-   Input galeri
-   Input prestasi

❌ Tidak bisa:

-   Mengelola akun pembina
-   Mengubah pengaturan sistem


## 3️⃣ Pembina

**Akses:**

-   Full read access (semua data)
-   Approve / reject data (opsional)
-   Melihat laporan
-   Melihat statistik
-   Monitoring aktivitas

❌ Tidak bisa:

-   Menghapus data inti sistem (opsional)


## 🔐 HALAMAN LOGIN

### ✅ **1 HALAMAN LOGIN SAJA**

Kenapa?

-   Lebih aman
-   Lebih simpel
-   Role ditentukan dari backend
-   Setelah login → redirect sesuai role

```text
/login
```

Redirect:

-   Anggota → Dashboard Anggota
-   Pengurus → Dashboard Admin
-   Pembina → Dashboard Pembina


# 🗄️ STRUKTUR DATABASE (DETAIL & RAPI)


## 🔑 `users`

> Akun login semua role

```sql
id              BIGINT (PK)
name            VARCHAR(100)
email           VARCHAR(100) UNIQUE
password        VARCHAR(255)
role            ENUM('anggota','pengurus','pembina')
is_active       BOOLEAN DEFAULT true
last_login_at   TIMESTAMP NULL
created_at
updated_at
```


## 🎮 `games`

```sql
id          BIGINT (PK)
name        VARCHAR(50)       -- Free Fire / Mobile Legends
slug        VARCHAR(50)
created_at
updated_at
```


## 🧩 `game_roles`

> Role dalam game (Tank, Jungler, Rusher)

```sql
id          BIGINT (PK)
game_id     BIGINT (FK -> games.id)
name        VARCHAR(50)
created_at
updated_at
```


## 👤 `members`

> Data siswa anggota e-sport

```sql
id              BIGINT (PK)
user_id         BIGINT (FK -> users.id)
nis             VARCHAR(20)
name            VARCHAR(100)
class           VARCHAR(20)
photo           VARCHAR(255)
game_id         BIGINT (FK -> games.id)
game_role_id    BIGINT (FK -> game_roles.id)
ign             VARCHAR(50)
game_account_id VARCHAR(50)
status          ENUM('active','inactive')
joined_at       DATE
created_at
updated_at
```


## 🧑‍💼 `staffs`

> Pengurus & pembina

```sql
id          BIGINT (PK)
user_id     BIGINT (FK -> users.id)
name        VARCHAR(100)
position    ENUM('ketua','wakil','sekretaris','bendahara','coach','pembina')
photo       VARCHAR(255)
contact     VARCHAR(50)
created_at
updated_at
```


## 📅 `events`

```sql
id          BIGINT (PK)
name        VARCHAR(100)
game_id     BIGINT (FK -> games.id)
type        ENUM('latihan','scrim','turnamen')
start_date  DATE
end_date    DATE
status      ENUM('upcoming','ongoing','finished')
created_at
updated_at
```


## 📝 `attendances`

> Absensi latihan / event

```sql
id          BIGINT (PK)
event_id    BIGINT (FK -> events.id)
member_id   BIGINT (FK -> members.id)
status      ENUM('hadir','izin','alpa')
note        TEXT
created_at
```


## 🏆 `achievements`

```sql
id          BIGINT (PK)
title       VARCHAR(100)
event_name  VARCHAR(100)
game_id     BIGINT (FK -> games.id)
rank        VARCHAR(50)
year        YEAR
created_at
updated_at
```


## 📢 `announcements`

```sql
id          BIGINT (PK)
title       VARCHAR(100)
content     TEXT
target      ENUM('anggota','pengurus','semua')
created_at
updated_at
```


## 🖼️ `galleries`

```sql
id          BIGINT (PK)
title       VARCHAR(100)
image       VARCHAR(255)
category    VARCHAR(50)
created_at
updated_at
```


## 📊 `activity_logs` (OPSIONAL TAPI PRO)

```sql
id
user_id
action
table_name
record_id
created_at
```


# 🔗 RELASI DATABASE (RINGKAS)

```
users -> members
users -> staffs
games -> game_roles
games -> members
events -> attendances
members -> attendances
games -> achievements
```
