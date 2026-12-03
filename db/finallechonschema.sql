CREATE TABLE IF NOT EXISTS customers (

    -- primary key for the customer table
    customer_id INT AUTO_INCREMENT PRIMARY KEY,

    -- customer name 
    customer_first_name VARCHAR(50) NOT NULL,
    customer_last_name VARCHAR(50) NOT NULL,

    -- customer address
    customer_address VARCHAR(50) NOT NULL,

    -- customer created at timestamp
    customer_created_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP 

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;


    -- table categories

CREATE TABLE IF NOT EXISTS categories (

    -- category primary key
    category_id INT AUTO_INCREMENT PRIMARY KEY,

    -- category name
    category_name VARCHAR(100) NOT NULL UNIQUE,

    -- category created at timestamp
    category_created_at TIMESTAMP 
    DEFAULT CURRENT_TIMESTAMP
);



-- products table --

CREATE TABLE IF NOT EXISTS products (
 product_id INT AUTO_INCREMENT PRIMARY KEY,
 category_id INT,
 description VARCHAR(50),
 price INT NOT NULL,
 availability ENUM('available', 'unavailable') NOT NULL DEFAULT 'available',
 product_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  FOREIGN KEY (category_id)
    REFERENCES categories(category_id)
    ON DELETE SET NULL

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;





-- orders table --

CREATE TABLE IF NOT EXISTS orders(
    order_id INT AUTO_INCREMENT PRIMARY KEY,

 --  foreign key references
    customer_id INT NOT NULL,
    product_id INT NOT NULL,

-- order timestamp not null by default
order_date TIMESTAMP NOT NULL
    DEFAULT CURRENT_TIMESTAMP,

-- order complete timestamp null by default
order_complete_date TIMESTAMP NULL
    DEFAULT NULL,

-- order table constraints and foreign keys 
CONSTRAINT fk_order_customer
    FOREIGN KEY (customer_id)
    REFERENCES customers(customer_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,

    -- CONSTRAINT: PROVIDE PROTECTION DURING DELETION

CONSTRAINT fk_order_product
    FOREIGN KEY (product_id)
    REFERENCES products(product_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT 

)ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;


-- insert statement 1: insert customers

INSERT INTO customers (
customer_first_name,
customer_last_name,
customer_address
) VALUES 
('Rodel', 'Saligumba', 'Alae, Manolo Fortich, Bukidnon'),
('John Lester', 'Toribio', 'Agusan Canyon, Manolo Fortich, Bukidnon'),
('Eunace Faith','Emactao','Dicklum, Manolo Fortich, Bukidnon'),
('Ariel', 'Cadavoz', 'Kihare, Manolo Fortich, Bukidnon');

-- insert statement 2: insert cateogry

  INSERT INTO categories (
    category_name
) VALUES
    ('Conchinillo'),
    ('Lechon de Leche'),
    ('Sakto Lechon'),
    ('Large Lechon'),
    ('Jumbo Lechon');


-- insert statement 3: insert products

INSERT INTO products (
    category_id,
    description,
    price,
    availability
) VALUES
    ('1', '10-15kg', '6000', 'available'),
    ('2', '20-25kg', '8000', 'available'),
    ('3', '30-35kg', '10000', 'available'),
    ('4', '40-50KG', '12000', 'available'),
    ('5', '60-70KG', '15000', 'available');

    
-- insert statement 4: insert orders
INSERT INTO orders (
    customer_id,
    product_id
)
VALUES
    (1,1),
    (2,3);







