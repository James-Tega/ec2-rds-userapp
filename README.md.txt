# EC2 + RDS User Registration App

This is a simple **PHP + MySQL application** hosted on **AWS EC2** and connected to an **Amazon RDS MySQL database**.

## Features
- User registration form (username + email).
- Data stored in Amazon RDS (MySQL).
- Deployed on an Ubuntu EC2 instance with Apache + PHP.
- Demonstrates cloud-hosted application with database integration.

## Tech Stack
- **AWS EC2** (Ubuntu + Apache + PHP)
- **Amazon RDS (MySQL)**
- **PHP**
- **MySQL**

## How it Works
1. Launch an EC2 instance and install Apache + PHP.
2. Create an RDS MySQL instance in the same VPC and allow EC2 security group access.
3. Deploy the PHP app (`index.php` + `test_db.php`) on EC2.
4. Use `schema.sql` to set up the database.

## Setup
1. Clone this repo:
   ```bash
   git clone https://github.com/<your-username>/ec2-rds-userapp.git
   cd ec2-rds-userapp

2. Update DB credentials in test_db.php.

3. Import schema:
mysql -h <rds-endpoint> -u <username> -p < schema.sql

4. Visit:
http://<ec2-public-ip>/index.php
