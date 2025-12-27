-- ============================================================
-- IUT Computer Society
-- Accounting & Budgeting System
-- Database Schema (MySQL 8+)
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- USERS & RBAC
-- ============================================================

CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE roles (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE, -- treasurer, auditor, viewer
    description VARCHAR(255)
);

CREATE TABLE user_roles (
    user_id BIGINT UNSIGNED NOT NULL,
    role_id BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (user_id, role_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- ============================================================
-- EVENTS & FESTIVALS
-- ============================================================

CREATE TABLE festivals (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    year INT NOT NULL
);

CREATE TABLE events (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    festival_id BIGINT UNSIGNED NULL,
    name VARCHAR(150) NOT NULL,
    event_type ENUM('festival', 'standalone') NOT NULL,
    start_date DATE,
    end_date DATE,
    status ENUM('planned', 'approved', 'completed') DEFAULT 'planned',
    FOREIGN KEY (festival_id) REFERENCES festivals(id)
);

-- ============================================================
-- BUDGETING DOMAIN (PLANNING ONLY)
-- ============================================================

CREATE TABLE cost_categories (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    unit VARCHAR(50),
    estimated_unit_price DECIMAL(12,2),
    preferred_vendor VARCHAR(150),
    category_id BIGINT UNSIGNED,
    FOREIGN KEY (category_id) REFERENCES cost_categories(id)
);

CREATE TABLE event_budget_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    event_id BIGINT UNSIGNED NOT NULL,
    item_id BIGINT UNSIGNED NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    estimated_unit_price DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (item_id) REFERENCES items(id)
);

CREATE TABLE event_budget_services (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    event_id BIGINT UNSIGNED NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    description VARCHAR(255),
    estimated_cost DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (category_id) REFERENCES cost_categories(id)
);

-- ============================================================
-- ACCOUNTING DOMAIN (REAL MONEY)
-- ============================================================

-- -------- Chart of Accounts --------
CREATE TABLE accounts (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    type ENUM('asset', 'liability', 'income', 'expense') NOT NULL
);

-- -------- Transactions (Logical Container) --------
CREATE TABLE transactions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    description VARCHAR(255),
    event_id BIGINT UNSIGNED NULL,
    reference_type VARCHAR(50), -- receipt, advance, income
    reference_id BIGINT UNSIGNED,
    posted_by BIGINT UNSIGNED NOT NULL,
    status ENUM('draft', 'posted') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (posted_by) REFERENCES users(id)
);

-- -------- Ledger Entries (Double Entry Core) --------
CREATE TABLE ledger_entries (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    transaction_id BIGINT UNSIGNED NOT NULL,
    account_id BIGINT UNSIGNED NOT NULL,
    debit DECIMAL(12,2) DEFAULT 0.00,
    credit DECIMAL(12,2) DEFAULT 0.00,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id),
    FOREIGN KEY (account_id) REFERENCES accounts(id),
    CHECK (debit >= 0),
    CHECK (credit >= 0)
);

-- ============================================================
-- RECEIPTS (FINANCIAL EVIDENCE)
-- ============================================================

CREATE TABLE receipts (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    receipt_number VARCHAR(100),
    vendor VARCHAR(150),
    receipt_date DATE,
    total_amount DECIMAL(12,2),
    file_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- EXPENSES (LINKS RECEIPTS + EVENTS)
-- ============================================================

CREATE TABLE expenses (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    event_id BIGINT UNSIGNED NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    receipt_id BIGINT UNSIGNED NOT NULL,
    description VARCHAR(255),
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (category_id) REFERENCES cost_categories(id),
    FOREIGN KEY (receipt_id) REFERENCES receipts(id)
);

-- ============================================================
-- CASH ADVANCES & SETTLEMENT
-- ============================================================

CREATE TABLE cash_advances (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    event_id BIGINT UNSIGNED NOT NULL,
    recipient_name VARCHAR(150) NOT NULL,
    amount_given DECIMAL(12,2) NOT NULL,
    given_date DATE NOT NULL,
    settled BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (event_id) REFERENCES events(id)
);

CREATE TABLE cash_advance_settlements (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    cash_advance_id BIGINT UNSIGNED NOT NULL,
    actual_spent DECIMAL(12,2) NOT NULL,
    returned_amount DECIMAL(12,2) NOT NULL,
    settlement_date DATE NOT NULL,
    FOREIGN KEY (cash_advance_id) REFERENCES cash_advances(id)
);

-- ============================================================
-- INCOME
-- ============================================================

CREATE TABLE incomes (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    event_id BIGINT UNSIGNED NULL,
    source ENUM('university', 'sponsor', 'registration') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    received_date DATE NOT NULL,
    description VARCHAR(255),
    FOREIGN KEY (event_id) REFERENCES events(id)
);

-- ============================================================
-- AUDIT LOG (OPTIONAL BUT RECOMMENDED)
-- ============================================================

CREATE TABLE audit_logs (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED,
    action VARCHAR(100),
    entity VARCHAR(100),
    entity_id BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

SET FOREIGN_KEY_CHECKS = 1;
