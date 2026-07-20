````md
# Mini Netflix on AWS
# Phase 1 - AWS Network Foundation

**Project:** Mini Netflix Application on AWS

**Phase:** 1

**Objective:** Design and build a secure, highly available AWS network that will host the Mini Netflix application.

---

# Table of Contents

1. Introduction
2. Architecture Overview
3. AWS Services Used
4. Network Design
5. IP Address Planning
6. Creating VPC
7. Creating Public Subnet
8. Creating Private Subnet
9. Creating Internet Gateway
10. Attaching Internet Gateway
11. Creating Elastic IP
12. Creating NAT Gateway
13. Creating Route Tables
14. Associating Route Tables
15. Creating Security Groups
16. Network Verification
17. Troubleshooting
18. Best Practices
19. Learning Outcomes

---

# 1. Introduction

Every cloud application starts with networking.

Before deploying servers, databases, or applications, AWS resources require a secure network where they can communicate with each other and with the Internet.

In this phase we build the complete AWS network infrastructure required for the Mini Netflix application.

By the end of this phase, students will understand:

- AWS Virtual Private Cloud (VPC)
- Public Subnets
- Private Subnets
- Internet Gateway
- NAT Gateway
- Route Tables
- Security Groups
- Public vs Private Networking

---

# 2. Architecture Overview

```

Internet
│
│
Internet Gateway
│
┌──────────────────────────────────────┐
│ VPC 10.0.0.0/16 │
│ │
│ Public Subnet │
│ 10.0.1.0/24 │
│ │
│ Web Server │
│ │
│ NAT Gateway │
│ │
├──────────────────────────────────────┤
│ │
│ Private Subnet │
│ 10.0.2.0/24 │
│ │
│ Database Server │
│ │
└──────────────────────────────────────┘

````

---

# 3. AWS Services Used

| Service          | Purpose                                      |
| ---------------- | -------------------------------------------- |
| VPC              | Creates an isolated virtual network          |
| Public Subnet    | Hosts Internet-facing resources              |
| Private Subnet   | Hosts backend resources                      |
| Internet Gateway | Provides Internet connectivity               |
| NAT Gateway      | Allows outbound Internet from private subnet |
| Route Table      | Controls traffic routing                     |
| Security Group   | Firewall for EC2 instances                   |
| Elastic IP       | Static public IP for NAT Gateway             |

---

# 4. Network Design

## VPC CIDR

```
10.0.0.0/16
```

Provides:

```
65,536 IP Addresses
```

---

## Public Subnet

```
10.0.1.0/24
```

Purpose

* Web Server
* NAT Gateway
* Load Balancer (later phases)

Available IPs

```
251
```

---

## Private Subnet

```
10.0.2.0/24
```

Purpose

* Database Server
* Future Internal Services

Available IPs

```
251
```

---

# 5. IP Address Planning

| Resource       | CIDR        |
| -------------- | ----------- |
| VPC            | 10.0.0.0/16 |
| Public Subnet  | 10.0.1.0/24 |
| Private Subnet | 10.0.2.0/24 |

---

# 6. Create VPC

## Navigation

AWS Console

↓

VPC

↓

Create VPC

---

## Configuration

Name

```
MiniNetflix-VPC
```

IPv4 CIDR

```
10.0.0.0/16
```

Tenancy

```
Default
```

DNS Resolution

```
Enabled
```

DNS Hostnames

```
Enabled
```

Click

```
Create VPC
```

---

## Verification

The VPC should appear as

```
MiniNetflix-VPC

State

Available
```

---

# Why DNS Hostnames?

Without DNS Hostnames

EC2 instances receive only private IPs.

With DNS Hostnames

AWS automatically assigns DNS names such as

```
ec2-54-123-45-67.ap-south-2.compute.amazonaws.com
```

---

# 7. Create Public Subnet

Navigate

```
VPC

↓

Subnets

↓

Create Subnet
```

Configuration

VPC

```
MiniNetflix-VPC
```

Subnet Name

```
Public-Subnet
```

Availability Zone

```
ap-south-2a
```

IPv4 CIDR

```
10.0.1.0/24
```

Click

```
Create Subnet
```

---

Enable Auto Assign Public IP

Navigate

```
Public Subnet

↓

Actions

↓

Edit Subnet Settings
```

Enable

```
Auto Assign Public IPv4 Address
```

Save

---

Why?

Every Web Server should automatically receive

* Public IP
* Internet Connectivity

---

# 8. Create Private Subnet

Navigate

```
Create Subnet
```

Configuration

Name

```
Private-Subnet
```

CIDR

```
10.0.2.0/24
```

Availability Zone

```
ap-south-2a
```

Click

```
Create Subnet
```

Do NOT enable

```
Auto Assign Public IP
```

---

Why?

Database servers should never be exposed to the Internet.

---

# 9. Create Internet Gateway

Navigate

```
VPC

↓

Internet Gateways

↓

Create
```

Configuration

Name

```
MiniNetflix-IGW
```

Click

```
Create
```

---

# 10. Attach Internet Gateway

Select

```
MiniNetflix-IGW
```

Choose

```
Actions

↓

Attach to VPC
```

Select

```
MiniNetflix-VPC
```

Click

```
Attach
```

---

Verification

State

```
Attached
```

---

Purpose

Internet Gateway enables

* Incoming Traffic
* Outgoing Traffic

Without an IGW

No EC2 instance can communicate with the Internet.

---

# 11. Allocate Elastic IP

Navigate

```
VPC

↓

Elastic IP

↓

Allocate Elastic IP
```

Click

```
Allocate
```

Purpose

Elastic IP provides a permanent public IP for the NAT Gateway.

---

# 12. Create NAT Gateway

Navigate

```
VPC

↓

NAT Gateway

↓

Create
```

Configuration

Name

```
MiniNetflix-NAT
```

Subnet

```
Public-Subnet
```

Elastic IP

```
Select Allocated Elastic IP
```

Connectivity

```
Public
```

Click

```
Create
```

Wait

```
Available
```

---

Purpose

Allows Private EC2 instances to

* Download Updates
* Install Packages
* Access AWS Services

while remaining inaccessible from the Internet.

---

# 13. Create Public Route Table

Navigate

```
VPC

↓

Route Tables

↓

Create
```

Name

```
Public-RT
```

Associate

```
MiniNetflix-VPC
```

---

Add Route

Destination

```
0.0.0.0/0
```

Target

```
Internet Gateway
```

Save

---

Meaning

Any traffic not inside the VPC

↓

Send to Internet Gateway

---

# 14. Associate Public Route Table

Navigate

```
Public Route Table

↓

Subnet Associations
```

Associate

```
Public Subnet
```

Save

---

# 15. Create Private Route Table

Create

```
Private-RT
```

Associate

```
MiniNetflix-VPC
```

Add Route

Destination

```
0.0.0.0/0
```

Target

```
NAT Gateway
```

Save

---

Associate

```
Private Subnet
```

---

Meaning

Private instances

↓

Cannot receive Internet traffic

↓

Can initiate outbound Internet requests

↓

Traffic flows through NAT Gateway

---

# 16. Create Security Groups

## Web Security Group

Navigate

```
EC2

↓

Security Groups

↓

Create
```

Name

```
MiniNetflix-Web-SG
```

Inbound Rules

| Type  | Port | Source    |
| ----- | ---- | --------- |
| SSH   | 22   | My IP     |
| HTTP  | 80   | 0.0.0.0/0 |
| HTTPS | 443  | 0.0.0.0/0 |

Outbound

```
All Traffic
```

Purpose

Protects Web Server.

---

## Database Security Group

Name

```
MiniNetflix-DB-SG
```

Inbound

| Type  | Port | Source                              |
| ----- | ---- | ----------------------------------- |
| MySQL | 3306 | MiniNetflix-Web-SG                  |
| SSH   | 22   | My IP (Optional for administration) |

Outbound

```
All Traffic
```

Purpose

Only the Web Server can connect to the database.

---

# 17. Network Verification

Verify

✅ VPC Created

✅ Public Subnet Created

✅ Private Subnet Created

✅ Internet Gateway Attached

✅ NAT Gateway Available

✅ Public Route Table Created

✅ Private Route Table Created

✅ Public Route Table Associated

✅ Private Route Table Associated

✅ Security Groups Created

---

# 18. Troubleshooting

## Internet not working on Public EC2

Check

* Internet Gateway attached
* Public Route Table
* Public IP assigned
* Security Group HTTP Rule

---

## Private EC2 cannot install packages

Check

* NAT Gateway Available
* Elastic IP Attached
* Private Route Table
* Route to NAT Gateway

---

## Cannot SSH

Check

* Port 22
* Key Pair
* Security Group
* Public IP

---

## Database not reachable

Check

* MySQL Port 3306
* Security Group
* Private IP
* Route Tables

---

# 19. Best Practices

✔ Never expose databases directly to the Internet.

✔ Use Private Subnets for backend resources.

✔ Restrict SSH access to your own public IP.

✔ Enable DNS Resolution and DNS Hostnames.

✔ Use separate Security Groups for each application tier.

✔ Keep the principle of least privilege for Security Group rules.

✔ Allocate Elastic IPs only when necessary.

✔ Plan CIDR ranges carefully to allow future expansion.

---

# Final Architecture After Phase 1

```

                    Internet
│
│
Internet Gateway
│
┌────────────────────────────────────────────┐
│ MiniNetflix-VPC (10.0.0.0/16) │
│ │
│ ┌─────────────────────┐ │
│ │ Public Subnet │ │
│ │ 10.0.1.0/24 │ │
│ │ │ │
│ │ NAT Gateway │ │
│ │ Web Server │ │
│ └─────────────────────┘ │
│ │
│ ┌─────────────────────┐ │
│ │ Private Subnet │ │
│ │ 10.0.2.0/24 │ │
│ │ │ │
│ │ Database Server │ │
│ └─────────────────────┘ │
└────────────────────────────────────────────┘

```

---

# Learning Outcomes

After completing Phase 1, students will be able to:

* Design AWS networks using VPCs.
* Configure public and private subnets.
* Provide Internet connectivity using an Internet Gateway.
* Enable secure outbound Internet access using a NAT Gateway.
* Configure Route Tables to control network traffic.
* Secure resources using Security Groups.
* Understand the difference between public and private networking.
* Prepare a production-ready network foundation for multi-tier applications.

---

# Next Phase

**Phase 2 - Compute Layer**

* Launch Web Server EC2
* Launch Database Server EC2
* Install Apache
* Install PHP
* Install MySQL
* Deploy Mini Netflix Application
* Connect Web Server to Database

```
```

This is structured as production-quality documentation suitable for GitHub or a course manual, with explanations, navigation paths, configuration values, verification, troubleshooting, best practices, and learning outcomes.
