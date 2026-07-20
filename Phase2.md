````md
# Mini Netflix on AWS
# Phase 2 - Database Layer (MySQL on EC2)

**Project:** Mini Netflix on AWS

**Phase:** 2

**Objective:** Deploy and configure a dedicated MySQL Database Server that stores movie metadata for the Mini Netflix application.

---

# Table of Contents

1. Introduction
2. Architecture
3. AWS Services Used
4. Prerequisites
5. Launch Database EC2
6. Connect to EC2
7. Update Ubuntu Server
8. Install MySQL Server
9. Verify MySQL Installation
10. Secure MySQL Installation
11. Configure MySQL for Local Access
12. Create Database
13. Create Movies Table
14. Insert Sample Records
15. Verify Data
16. Configure Security Group
17. Database Information
18. Verification
19. Troubleshooting
20. Best Practices
21. Learning Outcomes

---

# 1. Introduction

A web application should never store data inside application files.

Instead, all application information is stored inside a relational database.

For the Mini Netflix application, MySQL is used to store movie information while the actual movie files are stored inside Amazon S3.

The application retrieves movie details from MySQL and streams videos from S3.

---

# 2. Architecture

```

                    Internet
                        │
                        │
                 Web Server (Future Phase)
                        │
                Port 3306 (MySQL)
                        │
        ┌────────────────────────────────┐
        │        Private Subnet          │
        │                                │
        │      Ubuntu Database Server    │
        │          MySQL Server          │
        └────────────────────────────────┘

```

---

# 3. AWS Services Used

| Service | Purpose |
|----------|----------|
| EC2 | Hosts MySQL Database |
| VPC | Provides isolated network |
| Private Subnet | Secures the database |
| Security Group | Controls MySQL access |
| Ubuntu 24.04 LTS | Operating System |
| MySQL Server | Relational Database |

---

# 4. Prerequisites

Before starting this phase, ensure:

- Phase 1 has been completed.
- VPC is created.
- Private Subnet is available.
- Database Security Group is created.
- SSH Key Pair is available.

---

# 5. Launch Database EC2

Navigate

```
AWS Console
    ↓
EC2
    ↓
Launch Instance
```

### Configuration

| Property | Value |
|----------|-------|
| Name | MiniNetflix-DB |
| AMI | Ubuntu Server 24.04 LTS |
| Instance Type | t2.micro |
| Key Pair | Existing Key Pair |
| Network | MiniNetflix-VPC |
| Subnet | Private Subnet |
| Auto Assign Public IP | Disabled |
| Security Group | MiniNetflix-DB-SG |

Launch the instance.

Wait until the instance reaches:

```
Running
```

Status Checks:

```
2/2 Passed
```

---

# 6. Connect to Database Server

If using a Bastion/Web Server:

```bash
ssh ubuntu@<Database-Private-IP>
```

Or connect through Session Manager if configured.

Verify login.

```bash
hostname
```

Expected output

```
ubuntu
```

---

# 7. Update Ubuntu Server

Update package repository.

```bash
sudo apt update
```

Upgrade installed packages.

```bash
sudo apt upgrade -y
```

---

# 8. Install MySQL Server

Install MySQL.

```bash
sudo apt install mysql-server -y
```

Verify installation.

```bash
mysql --version
```

Example

```
mysql Ver 8.x
```

---

# 9. Verify MySQL Service

Check service status.

```bash
sudo systemctl status mysql
```

Expected

```
active (running)
```

Enable automatic startup.

```bash
sudo systemctl enable mysql
```

---

# 10. Secure MySQL Installation

Run the security configuration.

```bash
sudo mysql_secure_installation
```

Recommended options

| Question | Recommendation |
|-----------|---------------|
| Validate Password Plugin | No |
| Remove Anonymous Users | Yes |
| Disallow Remote Root Login | Yes |
| Remove Test Database | Yes |
| Reload Privileges | Yes |

---

# 11. Login to MySQL

Login as root.

```bash
sudo mysql
```

Verify prompt.

```
mysql>
```

---

# 12. Create Database

Create the Mini Netflix database.

```sql
CREATE DATABASE Netflix;
```

Verify databases.

```sql
SHOW DATABASES;
```

Expected

```
information_schema
mysql
performance_schema
sys
Netflix
```

Switch database.

```sql
USE Netflix;
```

Verify.

```sql
SELECT DATABASE();
```

Expected

```
Netflix
```

---

# 13. Create Movies Table

Create the table used by the application.

```sql
CREATE TABLE movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    genre VARCHAR(50),
    description TEXT,
    movie_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Verify table.

```sql
SHOW TABLES;
```

Expected

```
movies
```

---

# 14. Verify Table Structure

Run

```sql
DESCRIBE movies;
```

Expected

| Column | Type |
|----------|------|
| id | INT |
| title | VARCHAR(100) |
| genre | VARCHAR(50) |
| description | TEXT |
| movie_url | VARCHAR(500) |
| created_at | TIMESTAMP |

---

# 15. Insert Sample Record

Insert a sample movie.

```sql
INSERT INTO movies
(title, genre, description, movie_url)
VALUES
(
'Sample Movie',
'Action',
'Demo Movie',
'https://sample-url/movie.mp4'
);
```

Verify.

```sql
SELECT * FROM movies;
```

Example Output

| id | title | genre |
|----|--------|--------|
|1|Sample Movie|Action|

---

# 11. Configure MySQL for Remote Connections

By default, MySQL listens only on the localhost interface (127.0.0.1), which prevents external servers from connecting.

Since our Mini Netflix Web Server will run on a separate EC2 instance, MySQL must be configured to listen on the private network interface.

---

## Step 1 - Locate the MySQL Configuration File

Run the following command:

```bash
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

---

## Step 2 - Locate the Bind Address

Find the following line:

```ini
bind-address = 127.0.0.1
```

Replace it with:

```ini
bind-address = 0.0.0.0
```

This instructs MySQL to listen on all available network interfaces.

> **Note:** Although MySQL is listening on all interfaces, access is still controlled by the EC2 Security Group and MySQL user permissions, so the database is not exposed to the public Internet.

Save the file.

Exit Nano.

```
CTRL + O
ENTER
CTRL + X
```

---

## Step 3 - Restart MySQL

Apply the configuration.

```bash
sudo systemctl restart mysql
```

Verify.

```bash
sudo systemctl status mysql
```

Expected

```
active (running)
```

---

# 12. Create Application Database User

Applications should never connect using the MySQL root account.

Create a dedicated application user.

Login to MySQL.

```bash
sudo mysql
```

---

Create the user.

```sql
CREATE USER 'netflixuser'@'%' IDENTIFIED BY 'Netflix@123';
```

---

Grant privileges.

```sql
GRANT ALL PRIVILEGES ON Netflix.* TO 'netflixuser'@'%';
```

Reload privileges.

```sql
FLUSH PRIVILEGES;
```

Verify.

```sql
SELECT user, host
FROM mysql.user;
```

Expected output

```
netflixuser     %
root            localhost
```

Exit MySQL.

```sql
EXIT;
```

---

# 13. Test Database Login

Verify that the application user can log in.

```bash
mysql -u netflixuser -p
```

Enter the password:

```
Netflix@123
```

Switch to the database.

```sql
USE Netflix;
```

Verify.

```sql
SHOW TABLES;
```

Expected

```
movies
```

---

# 14. Create Database

```sql
CREATE DATABASE Netflix;
```

Switch database.

```sql
USE Netflix;
```

---

# 15. Create Movies Table

(Existing section)

---

# 16. Insert Sample Record

(Existing section)

---

# 17. Configure Database Security Group

(Existing section)

---

# 18. Database Information

Record the following values for use during the Web Server configuration.

| Parameter | Value |
|------------|-------|
| Database Server Private IP | __________________ |
| Database Name | Netflix |
| Database User | netflixuser |
| Database Password | Netflix@123 |
| MySQL Port | 3306 |
| Table Name | movies |

These values will be used later in the application's `db.php` configuration file.









# 16. Configure Database Security Group

Inbound Rules

| Type | Port | Source |
|------|------|---------|
| MySQL | 3306 | MiniNetflix-Web-SG |
| SSH | 22 | Your Public IP (Optional) |

Outbound

```
All Traffic
```

Purpose

Only the web server should communicate with the database.

---

# 17. Database Information

Record the following values.

| Parameter | Value |
|-----------|-------|
| Database Name | Netflix |
| Table Name | movies |
| Database Server Private IP | __________________ |
| Port | 3306 |
| Database Engine | MySQL |
| Operating System | Ubuntu 24.04 LTS |

These values will be required during Web Server configuration.

---

# 18. Verification Checklist

Verify the following:

- EC2 instance is running.
- Ubuntu is updated.
- MySQL is installed.
- MySQL service is running.
- MySQL starts automatically after reboot.
- Database "Netflix" exists.
- Table "movies" exists.
- Sample data inserted successfully.
- Security Group configured.

---

# 19. Troubleshooting

## MySQL service not running

Check

```bash
sudo systemctl status mysql
```

Restart

```bash
sudo systemctl restart mysql
```

---

## Cannot login

```bash
sudo mysql
```

instead of

```bash
mysql -u root -p
```

---

## Database not found

Verify

```sql
SHOW DATABASES;
```

---

## Table not found

Verify

```sql
SHOW TABLES;
```

---

## Port 3306 blocked

Check Security Group.

Confirm inbound rule exists.

---

# 20. Best Practices

- Keep database servers inside Private Subnets.
- Never expose MySQL directly to the Internet.
- Restrict MySQL access using Security Groups.
- Backup databases regularly.
- Use strong passwords for production environments.
- Do not use the root account for application connectivity.

---

# Final Architecture

```

                 Internet
                     │
                     │
             (Future Web Server)
                     │
          MySQL Port 3306
                     │
      ┌────────────────────────────┐
      │      Ubuntu EC2            │
      │                            │
      │      MySQL Server          │
      │                            │
      │  Database : Netflix        │
      │  Table    : movies         │
      └────────────────────────────┘

```

---

# Learning Outcomes

After completing this phase, students will be able to:

- Launch a dedicated Database EC2 instance.
- Install MySQL Server on Ubuntu.
- Configure and verify the MySQL service.
- Create databases and tables.
- Insert and retrieve records using SQL.
- Configure Security Groups for database communication.
- Understand why databases are isolated inside private subnets.
- Prepare a production-ready database backend for the Mini Netflix application.

---

# Next Phase

**Phase 3 – Amazon S3 Storage**

In the next phase, students will:

- Create an Amazon S3 Bucket
- Configure Public Read Access
- Upload Movies
- Understand Bucket Policies
- Prepare storage for application integration
````
