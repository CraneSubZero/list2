-- Core schema reflecting your phpMyAdmin screenshots
CREATE DATABASE IF NOT EXISTS list CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE list;

CREATE TABLE IF NOT EXISTS inventory (
  ID_Num varchar(100) NOT NULL,
  Product_Name varchar(250) NOT NULL,
  Product_Description varchar(250) NOT NULL,
  Product_Purchase_Price int(250) NOT NULL,
  Product_Sales_Price int(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS purchase_table (
  ID_Num varchar(100) NOT NULL,
  Product_Name varchar(250) NOT NULL,
  Product_Description varchar(250) NOT NULL,
  Quantity int(250) NOT NULL,
  Product_Purchase_Price int(250) NOT NULL,
  Purchase_Date date DEFAULT NULL,
  Purchase_Time time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS sales_table (
  ID_Num varchar(100) NOT NULL,
  Product_Name varchar(250) NOT NULL,
  Product_Description varchar(250) NOT NULL,
  Quantity int(250) NOT NULL,
  Product_Sales_Price int(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS users (
  id int(11) NOT NULL AUTO_INCREMENT,
  username varchar(100) NOT NULL,
  password_hash varchar(255) NOT NULL,
  role varchar(20) NOT NULL DEFAULT 'user',
  created_at datetime DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS settings (
  id int(11) NOT NULL AUTO_INCREMENT,
  site_name varchar(100) NOT NULL,
  theme varchar(20) NOT NULL DEFAULT 'light',
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

