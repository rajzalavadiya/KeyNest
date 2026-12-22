# KeyNest

An Android app for storing and managing your passwords, with a PHP + MySQL backend.

Download the APK: https://rajzalavadiya.in/KeyNest/KeyNest.apk

## Project structure

```
KeyNest/
├── android-app/                  Android Studio project (Java, Volley)
│   └── app/src/main/java/com/crown/passwordmanager/
│       ├── ApiConfig.java        all server URLs (change BASE_URL here)
│       ├── *Activity.java        screens
│       ├── DataModel.java
│       └── RecyclerAdapter.java
│
├── backend/                      PHP API the app calls
│   ├── api/
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   ├── register.php
│   │   │   ├── change-password.php
│   │   │   └── forgot-password.php
│   │   ├── vault/
│   │   │   ├── list.php
│   │   │   ├── add.php
│   │   │   ├── update.php
│   │   │   └── delete.php
│   │   └── contact.php
│   ├── config/
│   │   └── config.example.php    copy to config.php (git-ignored)
│   └── includes/
│       └── bootstrap.php         DB connection and shared helpers
│
└── database/
    ├── schema.sql                tables for a fresh install
    └── migrate_from_legacy.sql   copies data from the old tables
```

## Database

| Table                 | Holds                                         |
|-----------------------|-----------------------------------------------|
| `kn_users`            | accounts (`login_id` = email or phone, hashed password) |
| `kn_vault_items`      | saved credentials, linked to `kn_users.id`    |
| `kn_contact_messages` | "Contact us" form submissions                 |

Tables use the `kn_` prefix so they can share one hosting database with other projects.

## Setup

### Backend (XAMPP or live server)

1. Create a database (locally: `keynest`) and import `database/schema.sql`.
2. Copy `backend/config/config.example.php` to `backend/config/config.php` and fill in the database login and mail addresses.
3. Upload or copy the `backend/` folder so it is reachable at the URL in `ApiConfig.BASE_URL`.

### Moving existing data from the old tables

If the old `user`, `password` and `contact` tables are in the same database:

1. Import `database/schema.sql`.
2. Run `database/migrate_from_legacy.sql`.

Old account passwords are copied as plain text. Each one is replaced with a hash the next time that user logs in.

### Android app

Requires **JDK 17** (Gradle 8.14 does not run on Java 25, which newer Android Studio versions bundle).

1. Open `android-app/` in Android Studio. Under *Settings → Build Tools → Gradle → Gradle JDK*, pick JDK 17.
2. Set `BASE_URL` in `ApiConfig.java`. For the emulator against local XAMPP: `http://10.0.2.2/<folder>/backend/api/`.
3. Build and run.

Build an APK from the command line (PowerShell):

```powershell
cd android-app
$env:JAVA_HOME = "C:\Program Files\Java\jdk-17"
.\gradlew.bat assembleDebug
# -> app\build\outputs\apk\debug\app-debug.apk
```

Signed release APK:

1. Create a signing key once (keep it and its password safe; every update must use the same key):
   ```powershell
   & "C:\Program Files\Java\jdk-17\bin\keytool.exe" -genkeypair -v -keystore C:\keys\keynest.jks -alias keynest -keyalg RSA -keysize 2048 -validity 10000
   ```
2. Copy `android-app/keystore.properties.example` to `android-app/keystore.properties` and fill in the passwords.
3. Build:
   ```powershell
   .\gradlew.bat assembleRelease
   # -> app\build\outputs\apk\release\app-release.apk
   ```

## API

All endpoints take `POST` form fields. An empty reply means the request failed.

| Endpoint                     | Fields                                          | Success reply                |
|------------------------------|-------------------------------------------------|------------------------------|
| `auth/login.php`             | `email`, `password`                             | `exist`                      |
| `auth/register.php`          | `name`, `email`, `password`                     | message                      |
| `auth/change-password.php`   | `email`, `oldPassword`, `password`              | message                      |
| `auth/forgot-password.php`   | `email`, `otp` — or — `email`, `password`       | message                      |
| `vault/list.php`             | `email`                                         | JSON `[{NO,title,date,user,password}]` |
| `vault/add.php`              | `email`, `title`, `date`, `user`, `password`    | `Submitted`                  |
| `vault/update.php`           | `email`, `NO`, `title`, `date`, `user`, `password` | `Updated`                 |
| `vault/delete.php`           | `email`, `NO`                                   | `Deleted`                    |
| `contact.php`                | `name`, `email`, `subject`, `massage`           | message                      |

## Known issues

These need changes in both the app and the API:

- **No login session.** The API identifies the user only by the `email` field, so anyone who knows a login ID can call `vault/list.php` and read that user's vault. The fix is to return a token from `login.php` and require it on every other call.
- **Password reset can be bypassed.** The OTP is generated and checked inside the app; `forgot-password.php` cannot verify it. The server should generate the OTP, store its hash with an expiry, and require it in the reset step.
- **Vault passwords are stored as plain text** in `kn_vault_items.secret`. They should be encrypted, ideally on the device before upload.
