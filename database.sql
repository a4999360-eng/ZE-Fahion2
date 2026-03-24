-- إنشاء قاعدة البيانات
CREATE DATABASE clothing_site;

-- استخدم القاعدة
USE clothing_site;

-- إنشاء جدول المستخدمين
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
