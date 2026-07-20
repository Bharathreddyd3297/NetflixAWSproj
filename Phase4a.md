# Mini Netflix on AWS
# Phase 4 - Web Server Deployment & Application Integration

**Project:** Mini Netflix on AWS

**Phase:** 4

**Objective:** Deploy the Web Server, configure PHP, Composer, AWS SDK, connect MySQL and Amazon S3, deploy the application, troubleshoot common issues, and verify movie upload and streaming.

---

# Table of Contents

1. Launch Web Server EC2
2. Install Apache Web Server
3. Install PHP
4. Install Composer
5. Install AWS SDK for PHP
6. Configure PHP Upload Limits
7. Attach IAM Role
8. Verify S3 Connectivity
9. Deploy Application Files
10. Configure Database Connection
11. Configure S3 Upload
12. Verify Application
13. Troubleshooting
14. Final Verification

---

# 1. Launch Web Server EC2

## Navigate

```
AWS Console
    ↓
EC2
    ↓
Launch Instance
```

## Configuration

| Property | Value |
|-----------|-------|
| Name | MiniNetflix-Web |
| Operating System | Ubuntu 24.04 LTS |
| Instance Type | t2.micro |
| Network | MiniNetflix-VPC |
| Subnet | Public Subnet |
| Public IP | Enable |
| Security Group | MiniNetflix-Web-SG |
| Key Pair | Existing Key Pair |
| IAM Role | (Attach in Step 7) |

Launch the instance.

Wait until

```
Running

2/2 Status Checks Passed
```

---

# 2. Install Apache Web Server

Update Ubuntu.

```bash
sudo apt update
sudo apt upgrade -y
```

Install Apache.

```bash
sudo apt install apache2 -y
```

Enable Apache.

```bash
sudo systemctl enable apache2
```

Start Apache.

```bash
sudo systemctl start apache2
```

Verify.

```bash
sudo systemctl status apache2
```

Expected

```
active (running)
```

Apache Document Root

```
/var/www/html
```

---

# 3. Install PHP

Install PHP and required extensions.

```bash
sudo apt install \
php \
php-cli \
php-mysql \
php-xml \
php-curl \
php-mbstring \
unzip -y
```

Verify PHP.

```bash
php -v
```

Verify extensions.

```bash
php -m
```

---

# 4. Install Composer

Download Composer.

```bash
sudo apt install composer -y
```

Verify installation.

```bash
composer --version
```

Expected

```
Composer version 2.x
```

---

## Composer Version Mismatch

Yesterday we encountered Composer dependency issues while installing the AWS SDK.

Verify installed version.

```bash
composer --version
```

If package installation fails

```bash
composer show aws/aws-sdk-php
```

Remove the package.

```bash
composer remove aws/aws-sdk-php
```

Install again.

```bash
composer require aws/aws-sdk-php
```

If installation fails because of missing XML support

```bash
sudo apt install php-xml -y
sudo systemctl restart apache2
```

Verify.

```bash
php -m | grep simplexml
```

Reinstall SDK.

```bash
composer require aws/aws-sdk-php
```

Verify.

```bash
composer show aws/aws-sdk-php
```

---

# 5. Install AWS SDK

Navigate to your project directory.

```bash
cd /var/www/html
```

Install SDK.

```bash
composer require aws/aws-sdk-php
```

After installation verify the following files exist.

```
composer.json

composer.lock

vendor/
```

Inside vendor

```
autoload.php
```

must exist.

Application uses

```php
require 'vendor/autoload.php';
```

to load AWS SDK.

---

# 6. Configure PHP Upload Limits

By default PHP only allows approximately 2MB uploads.

Our movie files are much larger.

Verify current limit.

```bash
php -i | grep upload_max_filesize
```

Locate php.ini.

```bash
sudo php --ini
```

Edit configuration.

```bash
sudo vi /etc/php/8.5/apache2/php.ini
```

Update the following values.

```ini
upload_max_filesize = 500M
post_max_size = 500M
memory_limit = 512M
max_execution_time = 600
max_input_time = 600
```

Save the file.

Restart Apache.

```bash
sudo systemctl restart apache2
```

Verify.

```bash
php -i | grep upload_max_filesize

php -i | grep post_max_size
```

Create PHP Information page.

```bash
echo "<?php phpinfo(); ?>" | sudo tee /var/www/html/info.php
```

Open

```
http://<WebServerPublicIP>/info.php
```

Verify

- upload_max_filesize
- post_max_size
- Loaded Configuration File

---

# 7. Attach IAM Role

Navigate

```
EC2

↓

MiniNetflix-Web

↓

Actions

↓

Security

↓

Modify IAM Role
```

Attach

```
MiniNetflix-S3-Role
```

Save.

---

# 8. Verify S3 Connectivity

Login to EC2.

Run

```bash
aws s3 ls
```

Expected

Bucket list appears.

Verify application bucket.

```bash
aws s3 ls s3://mini-netflix-movies-12345
```

Expected

Movie files are listed.

If this command fails

Check

- IAM Role attached
- S3 permissions
- Bucket name

---

# 9. Deploy Application Files

Copy application files into

```
/var/www/html
```

Project Structure

```
/var/www/html

admin.php

index.php

db.php

composer.json

composer.lock

css/

vendor/

info.php
```

Verify.

```bash
ls
```

Expected

```
admin.php
composer.json
composer.lock
css
db.php
index.php
info.php
vendor
```

---

# 10. Configure Database Connection

Edit

```
db.php
```

Update

```php
$host="DATABASE_PRIVATE_IP";
$dbname="Netflix";
$username="netflixuser";
$password="Netflix@123";
```

Verify database connectivity.

Open

```
http://<PublicIP>/index.php
```

Movies should load successfully.

---

# 11. Configure S3 Upload

Open

```
admin.php
```

Verify bucket configuration.

```php
$bucket='mini-netflix-movies-12345';
```

Verify region.

```php
'region' => 'ap-south-2'
```

Ensure

```php
require 'vendor/autoload.php';
```

is included.

Upload a movie.

Expected

Movie uploaded to

```
S3

↓

movies/

↓

movie.mp4
```

Database record inserted.

---

# 12. Verify Application

Open

```
http://<PublicIP>
```

Verify

- Home Page opens
- Movies displayed
- Admin page opens
- Upload works
- Database updated
- S3 updated
- Movie plays

---

# 13. Troubleshooting

## Issue 1

Composer Package Missing

Verify

```bash
composer show aws/aws-sdk-php
```

Reinstall

```bash
composer remove aws/aws-sdk-php

composer require aws/aws-sdk-php
```

---

## Issue 2

Missing XML Extension

Install

```bash
sudo apt install php-xml -y
```

Restart

```bash
sudo systemctl restart apache2
```

Verify

```bash
php -m | grep simplexml
```

---

## Issue 3

Movie Upload Failed

Verify

```bash
php -i | grep upload_max_filesize

php -i | grep post_max_size
```

Increase limits inside

```
php.ini
```

Restart Apache.

---

## Issue 4

Apache Errors

Check

```bash
tail -50 /var/log/apache2/error.log
```

---

## Issue 5

AWS SDK Verification

```bash
composer show aws/aws-sdk-php
```

---

## Issue 6

Verify Bucket

```bash
aws s3 ls s3://mini-netflix-movies-12345
```

---

# 14. Final Verification Checklist

✅ Apache Installed

✅ PHP Installed

✅ Composer Installed

✅ AWS SDK Installed

✅ IAM Role Attached

✅ S3 Bucket Accessible

✅ Database Connected

✅ Movies Table Accessible

✅ PHP Upload Limit Increased

✅ Movie Upload Successful

✅ Movie Stored in Amazon S3

✅ Database Record Created

✅ Home Page Displays Movies

✅ Movie Streaming Works

---

# Output of Phase 4

At the end of this phase, students will have:

- A fully configured Ubuntu Web Server.
- Apache serving the Mini Netflix application.
- PHP configured for large file uploads.
- Composer installed with the AWS SDK.
- IAM Role providing secure access to Amazon S3.
- MySQL database integrated with the application.
- Movie uploads stored in Amazon S3.
- Movie metadata stored in MySQL.
- A functional web application capable of uploading and streaming movies.

The application is now ready for **Phase 5 – High Availability using AMI, Target Groups, and Application Load Balancer (ALB).**