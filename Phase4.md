Phase 4 – Web Server Deployment & Application Integration

This phase should include:

1. Objective
Launch the Web Server EC2
Install Apache
Install PHP
Configure PHP
Install Composer
Install AWS SDK
Configure IAM Role
Configure Database Connectivity
Configure S3 Connectivity
Deploy Mini Netflix Application
Troubleshoot common issues
Verify Movie Upload and Streaming
Table of Contents
Section 1

Launching Web Server EC2

Ubuntu Server
Instance Type
Security Group
Key Pair
IAM Role Attachment
Public IP Verification
Section 2

Apache Installation

Commands

sudo apt update
sudo apt install apache2 -y
sudo systemctl enable apache2
sudo systemctl start apache2

Verification

systemctl status apache2
Section 3

PHP Installation

Install

sudo apt install php php-cli php-mysql php-xml php-curl php-mbstring unzip -y

Verify

php -v
Section 4

Composer Installation

Install Composer

Verify

composer --version
Section 5

Deploy Application Files

Directory

/var/www/html

Application structure

/var/www/html
│
├── admin.php
├── index.php
├── db.php
├── composer.json
├── composer.lock
├── css/
│      style.css
├── vendor/
└── info.php

For every file, the documentation should include:

Purpose
Complete source code
Explanation of each function
How it interacts with MySQL
How it interacts with S3
Common mistakes
Expected output

For example:

db.php
Purpose
Database connection flow
Variables used
Connection string
Error handling
Complete source code
Explanation line by line
admin.php
Upload form
File validation
Upload to S3
Insert into MySQL
Success flow
Error flow
Complete source code
Explanation line by line
index.php
Retrieve movies
Display cards
Generate S3 links
HTML layout
Complete source code
Explanation line by line
Section 6

Composer & AWS SDK

This deserves its own chapter because it caused several real issues.

Document:

composer require aws/aws-sdk-php

Explain:

What Composer is
What vendor/ contains
What autoload.php does
Why composer.json exists
Why composer.lock exists
Why the AWS SDK is required
Section 7

Real-World Troubleshooting (Based on Our Lab)

Instead of hiding the issues, document them.

Issue 1 – AWS SDK Installation Failed

Commands used:

composer show aws/aws-sdk-php
composer remove aws/aws-sdk-php
composer require aws/aws-sdk-php

Cause:

Version mismatch
Missing PHP extension

Resolution:

sudo apt install php-xml -y
sudo systemctl restart apache2

php -m | grep simplexml

composer require aws/aws-sdk-php
Issue 2 – Composer Version Mismatch

Explain:

Why Composer rejected the package
How dependency resolution works
Why reinstalling fixed it

Commands:

composer remove aws/aws-sdk-php
composer require aws/aws-sdk-php
composer show aws/aws-sdk-php
Issue 3 – Upload Size Limited to 2 MB

Symptoms:

Unable to upload movie

Verification:

php -i | grep upload_max_filesize

Locate configuration:

sudo php --ini

Edit:

sudo vi /etc/php/8.5/apache2/php.ini

Change:

upload_max_filesize = 500M
post_max_size = 500M
memory_limit = 512M
max_execution_time = 600
max_input_time = 600

Restart Apache:

sudo systemctl restart apache2

Verify:

php -i | grep upload_max_filesize
php -i | grep post_max_size
Issue 4 – Apache Error Logs

Commands:

tail -50 /var/log/apache2/error.log

Explain:

Where Apache logs are stored
How to identify PHP errors
How to troubleshoot upload failures
Issue 5 – PHP Information

Create

echo "<?php phpinfo(); ?>" | sudo tee /var/www/html/info.php

Purpose:

Verify PHP configuration
Loaded extensions
Upload limits
Loaded php.ini
Section 8

Testing

Test:

Database connection
IAM Role
S3 Upload
Movie Upload
MySQL Insert
Movie Streaming
Section 9

Validation

At the end, verify:

✅ Apache running

✅ PHP installed

✅ Composer installed

✅ AWS SDK installed

✅ IAM Role attached

✅ Database connected

✅ S3 connected

✅ Upload working

✅ Movie streaming