# Fresh Ecommerce Admin Setup

## 1. Create the database

1. Open phpMyAdmin.
2. Import `database.sql`.
3. Confirm the database name is `fresh_ecom`.

If you already imported the previous admin database, import only `auth_schema.sql` to add the new `users` table.

## 2. Check database connection

Open `admin/includes/config.php` and update these values if your MySQL settings are different:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "fresh_ecom";
```

## 3. Run the project

Place this folder inside your PHP server folder, for example `htdocs/ecom` in XAMPP.

Open:

```text
http://localhost/ecom/index.php
```

Customer authentication pages:

```text
Register: http://localhost/ecom/auth/register.php
Login:    http://localhost/ecom/auth/login.php
Profile:  http://localhost/ecom/profile.php
```

Default admin login:

```text
Username: admin
Password: admin123
```

## 4. Image uploads

Product images are stored in the local `uploads/` folder.

Make sure your PHP server can write to that folder.

## 5. eSewa sandbox setup

If you already imported the database before the eSewa payment fields were added, open phpMyAdmin, select `fresh_ecom`, and run:

```sql
SOURCE esewa_schema_update.sql;
```

If `SOURCE` is not available in phpMyAdmin, open `esewa_schema_update.sql`, copy the SQL, and run it in the SQL tab.

The sandbox configuration is in `config/esewa.php`.

```php
const ESEWA_PRODUCT_CODE = "EPAYTEST";
const ESEWA_SECRET_KEY = "8gBm/:&EnhH.1/q";
const ESEWA_BASE_URL = "http://localhost/ecom";
```

For local XAMPP, keep `ESEWA_BASE_URL` as `http://localhost/ecom` if this project is served from `htdocs/ecom`. If your URL is different, update only that value.

eSewa sandbox test login:

```text
eSewa ID: 9711111111 / 9711111112 / 9711111113 / 9711111114
Password: Nepal@123
MPIN: 1122 (for application only)
Token: 123456
Merchant/Product Code: EPAYTEST
```

For production, eSewa provides the live merchant/product code and secret key after merchant approval. Replace the sandbox values in `config/esewa.php` only after production credentials are issued.

## 6. Khalti sandbox setup

If you already imported the database before the Khalti payment fields were added, open phpMyAdmin, select `fresh_ecom`, and run the SQL from `khalti_schema_update.sql`.

The Khalti sandbox configuration is in `config/khalti.php`.

```php
const KHALTI_SECRET_KEY = "YOUR_KHALTI_SECRET_KEY_HERE";
const KHALTI_BASE_URL = "http://localhost/ecom";
```

Put your Khalti sandbox secret key in `KHALTI_SECRET_KEY`. Khalti provides the key from the test merchant dashboard at `https://test-admin.khalti.com`.

For local XAMPP, keep `KHALTI_BASE_URL` as `http://localhost/ecom` if this project is served from `htdocs/ecom`. If your URL is different, update only that value.

For production, replace the sandbox key with the production secret key from Khalti merchant admin and set `KHALTI_SANDBOX` to `false`.
