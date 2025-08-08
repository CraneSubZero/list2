-- Create a materialized stocks_inventory table from your existing schema
-- Columns: ID_Num (varchar), Product_Name, Product_Description, purchase_quantity, sales_quantity, stocks, gross_income

CREATE TABLE IF NOT EXISTS stocks_inventory (
  ID_Num varchar(100) NOT NULL,
  Product_Name varchar(250) NOT NULL,
  Product_Description varchar(250) NOT NULL,
  purchase_quantity int(250) NOT NULL DEFAULT 0,
  sales_quantity int(250) NOT NULL DEFAULT 0,
  stocks int(250) NOT NULL DEFAULT 0,
  gross_income int(250) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

TRUNCATE TABLE stocks_inventory;

INSERT INTO stocks_inventory (ID_Num, Product_Name, Product_Description, purchase_quantity, sales_quantity, stocks, gross_income)
SELECT i.ID_Num,
       i.Product_Name,
       i.Product_Description,
       IFNULL(p.total_purchase_qty,0) AS purchase_quantity,
       IFNULL(s.total_sales_qty,0) AS sales_quantity,
       IFNULL(p.total_purchase_qty,0) - IFNULL(s.total_sales_qty,0) AS stocks,
       IFNULL(s.total_sales_qty,0) * i.Product_Sales_Price AS gross_income
FROM inventory i
LEFT JOIN (
  SELECT ID_Num, SUM(Quantity) AS total_purchase_qty
  FROM purchase_table
  GROUP BY ID_Num
) p ON p.ID_Num = i.ID_Num
LEFT JOIN (
  SELECT ID_Num, SUM(Quantity) AS total_sales_qty
  FROM sales_table
  GROUP BY ID_Num
) s ON s.ID_Num = i.ID_Num
ORDER BY i.ID_Num;

-- Optional: Create an updatable view for live computation instead of a table
CREATE OR REPLACE VIEW stocks_inventory_view AS
SELECT i.ID_Num,
       i.Product_Name,
       i.Product_Description,
       IFNULL(p.total_purchase_qty,0) AS purchase_quantity,
       IFNULL(s.total_sales_qty,0) AS sales_quantity,
       IFNULL(p.total_purchase_qty,0) - IFNULL(s.total_sales_qty,0) AS stocks,
       IFNULL(s.total_sales_qty,0) * i.Product_Sales_Price AS gross_income
FROM inventory i
LEFT JOIN (
  SELECT ID_Num, SUM(Quantity) AS total_purchase_qty
  FROM purchase_table
  GROUP BY ID_Num
) p ON p.ID_Num = i.ID_Num
LEFT JOIN (
  SELECT ID_Num, SUM(Quantity) AS total_sales_qty
  FROM sales_table
  GROUP BY ID_Num
) s ON s.ID_Num = i.ID_Num
ORDER BY i.ID_Num;

