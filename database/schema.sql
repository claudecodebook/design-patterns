-- Migration: create_products_table
-- Database: MySQL 8.0+

CREATE TABLE IF NOT EXISTS products (
                                        id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                                        name        VARCHAR(255)    NOT NULL,
    price       DECIMAL(10, 2)  NOT NULL,
    category    VARCHAR(100)    NOT NULL,
    stock       INT             NOT NULL DEFAULT 0,

    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP       NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

    -- Índices simples
    INDEX idx_category   (category),
    INDEX idx_stock      (stock),
    INDEX idx_price      (price),
    INDEX idx_created_at (created_at),

    -- Índice compuesto
    INDEX idx_category_stock (category, stock),

    -- Índice FULLTEXT para búsquedas de texto
    FULLTEXT INDEX idx_search (name, category)
    )
    ENGINE = InnoDB
    DEFAULT CHARSET = utf8mb4
    COLLATE = utf8mb4_unicode_ci;
-- Datos de ejemplo

INSERT INTO products (name, price, category, stock) VALUES
                                                        ('Laptop Dell XPS 15', 1299.99, 'Electronics', 8),
                                                        ('Wireless Mouse',      24.99, 'Electronics', 150),
                                                        ('Office Desk',        299.99, 'Furniture',   12),
                                                        ('Ergonomic Chair',    399.99, 'Furniture',    5),
                                                        ('USB-C Cable',         12.99, 'Accessories', 200);
