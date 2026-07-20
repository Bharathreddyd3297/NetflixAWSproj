# Mini Netflix on AWS
# Phase 3 – Amazon S3 Storage Configuration

**Project:** Mini Netflix on AWS

**Phase:** 3

**Objective:** Create an Amazon S3 bucket to store movie files, configure the required permissions, make the bucket publicly accessible for video streaming, and collect all required information for application integration.

---

# Table of Contents

1. Introduction
2. Architecture
3. AWS Services Used
4. Prerequisites
5. What is Amazon S3?
6. Why S3 for Movie Storage?
7. Create S3 Bucket
8. Configure Bucket Settings
9. Disable Block Public Access
10. Configure Object Ownership
11. Create Folder Structure
12. Upload Sample Movie
13. Configure Bucket Policy
14. Verify Public Access
15. Collect Bucket Information
16. Verification Checklist
17. Troubleshooting
18. Best Practices
19. Learning Outcomes

---

# 1. Introduction

Large media files should never be stored on a web server.

Instead, production applications use an object storage service to store images, videos, documents, backups, and other static content.

Amazon Simple Storage Service (Amazon S3) is AWS's scalable object storage service capable of storing virtually unlimited data with high durability and availability.

In the Mini Netflix project:

- MySQL stores movie information.
- Amazon S3 stores movie files.
- The web application retrieves movie information from MySQL and streams the movie directly from S3.

---

# 2. Architecture

```

                   Internet
                       │
                       │
              Mini Netflix Website
                       │
              Reads movie metadata
                 from MySQL
                       │
             Displays movie list
                       │
                       ▼
              Amazon S3 Bucket
             mini-netflix-movies
                       │
               MP4 Movie Files

```

---

# 3. AWS Services Used

| Service | Purpose |
|----------|----------|
| Amazon S3 | Store movie files |
| Bucket Policy | Public Read Access |
| Object Ownership | Manage object permissions |

---

# 4. Prerequisites

Before starting this phase, ensure:

- Phase 1 completed
- Phase 2 completed
- AWS Account available
- Appropriate IAM permissions to create S3 buckets

---

# 5. What is Amazon S3?

Amazon S3 (Simple Storage Service) is an object storage service.

Unlike traditional file systems, S3 stores data as **objects** inside **buckets**.

Example:

```

Bucket
│
├── movies/
│ ├── movie1.mp4
│ ├── movie2.mp4
│ └── movie3.mp4

```

Each object has a unique URL.

Example:

```

https://mini-netflix-movies.s3.ap-south-2.amazonaws.com/movies/movie.mp4

```

---

# 6. Why S3 for Movie Storage?

Advantages:

- Unlimited storage
- High durability (11 nines)
- High availability
- Global accessibility
- Low cost
- Secure access control
- Easy integration with EC2

---

# 7. Create S3 Bucket

Navigate

```

AWS Console
↓

S3
↓

Create Bucket

```

### Bucket Configuration

Bucket Name

```

mini-netflix-movies-12345

```

> Bucket names must be globally unique.

AWS Region

```

ap-south-2

```

Bucket Type

```

General Purpose

```

Object Ownership

```

ACLs Disabled
Bucket owner enforced

```

Leave the remaining settings as default.

Click

```

Create Bucket

```

---

# 8. Configure Bucket Settings

Open the bucket.

Navigate

```

Properties

```

Verify

- Versioning (Disabled)
- Encryption (Default)
- Bucket Key (Default)

No changes are required.

---

# 9. Disable Block Public Access

Open

```

Permissions

↓

Block Public Access

↓

Edit

```

Disable

```

✔ Block all public access

```

AWS displays a warning.

Acknowledge the warning.

Save changes.

---

## Why?

The Mini Netflix application streams videos directly from S3.

If public access remains blocked, users will receive:

```

AccessDenied

```

when attempting to watch movies.

---

# 10. Configure Object Ownership

Navigate

```

Permissions

↓

Object Ownership

```

Verify

```

Bucket owner enforced

ACLs Disabled

```

This is the AWS recommended configuration.

Object access will be controlled using Bucket Policies instead of ACLs.

---

# 11. Create Folder Structure

Open the bucket.

Click

```

Create Folder

```

Folder Name

```

movies

```

Click

```

Create Folder

```

The bucket should now contain

```

movies/

```

---

# 12. Upload Sample Movie

Open

```

movies/

```

Click

```

Upload

```

Select any MP4 movie.

Click

```

Upload

```

Wait until upload completes.

---

# 13. Configure Bucket Policy

Navigate

```

Permissions

↓

Bucket Policy

↓

Edit

```

Paste the following policy.

Replace the bucket name if different.

```json
{
  "Version": "2012-10-17",
  "Statement": [
    {
      "Sid": "PublicReadMovies",
      "Effect": "Allow",
      "Principal": "*",
      "Action": "s3:GetObject",
      "Resource": "arn:aws:s3:::mini-netflix-movies-12345/*"
    }
  ]
}
```

Click

```

Save Changes

```

---

## Why?

This policy allows anyone on the Internet to read movie files.

The application can stream videos directly without requiring authentication.

---

# 14. Verify Public Access

Select the uploaded movie.

Copy the Object URL.

Example

```

https://mini-netflix-movies-12345.s3.ap-south-2.amazonaws.com/movies/sample.mp4

```

Open the URL in a browser.

Expected Result

- Movie downloads
- or
- Movie plays directly in the browser

No AccessDenied error should appear.

---

# 15. Collect Bucket Information

Record the following information.

| Parameter | Value |
|------------|-------|
| Bucket Name | mini-netflix-movies-12345 |
| AWS Region | ap-south-2 |
| Folder Name | movies |
| Bucket ARN | arn:aws:s3:::mini-netflix-movies-12345 |
| Sample Movie URL | __________________________ |
| Bucket URL | https://mini-netflix-movies-12345.s3.ap-south-2.amazonaws.com |

These values will be used during Web Server configuration.

---

# 16. Verification Checklist

Verify the following:

- Bucket created successfully
- Bucket name is globally unique
- Block Public Access disabled
- Object Ownership configured
- Bucket Policy applied
- movies folder created
- Sample MP4 uploaded
- Movie accessible through browser
- Object URL copied

---

# 17. Troubleshooting

## AccessDenied

Possible causes:

- Block Public Access enabled
- Bucket Policy missing
- Incorrect Bucket ARN
- Incorrect Object URL

---

## Upload Failed

Check

- Internet connectivity
- IAM permissions
- File size
- AWS Region

---

## 403 Forbidden

Verify

- Bucket Policy
- Object URL
- Public Access settings

---

## Object Not Found

Verify

- Folder name
- File name
- Correct object path

---

# 18. Best Practices

- Use globally unique bucket names.
- Keep Object Ownership as **Bucket owner enforced**.
- Prefer Bucket Policies over ACLs.
- Organize objects using folders.
- Store only media files in the bucket.
- Enable Versioning in production environments.
- Use CloudFront instead of public buckets for production streaming.

---

# Final Architecture

```

                  Internet
                      │
                      │
             Mini Netflix Website
                      │
          Reads metadata from MySQL
                      │
          Streams videos from S3
                      │
              Amazon S3 Bucket
      mini-netflix-movies-12345
                      │
                 movies/
                      │
         movie1.mp4
         movie2.mp4
         movie3.mp4

```

---

# Learning Outcomes

After completing this phase, students will be able to:

- Understand Amazon S3 architecture.
- Create and configure an S3 bucket.
- Configure Object Ownership.
- Manage Block Public Access settings.
- Create Bucket Policies.
- Upload media files.
- Make objects publicly accessible.
- Verify object accessibility using browser URLs.
- Prepare centralized storage for application deployment.

---

# Next Phase

**Phase 4 – IAM Roles and Web Server Deployment**

In the next phase, students will:

- Create an IAM Role for EC2
- Grant S3 access without Access Keys
- Launch the Web Server
- Install Apache
- Install PHP
- Install Composer
- Install AWS SDK
- Configure database connectivity
- Configure S3 integration
- Deploy the Mini Netflix application