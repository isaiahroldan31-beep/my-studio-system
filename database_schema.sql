-- Online Booking and Sales Management System Database Schema
-- For Photography Studio Management System
-- PostgreSQL Database (Supabase Compatible)

-- ===========================================
-- CORE TABLES
-- ===========================================

-- Users table (for admin users)
CREATE TABLE users (
    user_id BIGSERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) DEFAULT 'staff' CHECK (role IN ('admin', 'staff')),
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- Customers table
CREATE TABLE customers (
    customer_id BIGSERIAL PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255), -- For customer login accounts
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    zip_code VARCHAR(10),
    date_of_birth DATE,
    gender VARCHAR(10) CHECK (gender IN ('male', 'female', 'other')),
    status VARCHAR(10) DEFAULT 'active' CHECK (status IN ('active', 'inactive', 'vip', 'new')),
    account_status VARCHAR(10) DEFAULT 'active' CHECK (account_status IN ('pending', 'active', 'suspended', 'banned')), -- Customer account status
    email_verified BOOLEAN DEFAULT FALSE,
    email_verification_token VARCHAR(255),
    password_reset_token VARCHAR(255),
    password_reset_expires TIMESTAMPTZ NULL,
    profile_image VARCHAR(255),
    preferred_time VARCHAR(10) CHECK (preferred_time IN ('morning', 'afternoon', 'evening')),
    favorite_package VARCHAR(50),
    special_notes TEXT,
    total_sessions INT DEFAULT 0,
    total_spent DECIMAL(10,2) DEFAULT 0.00,
    average_rating DECIMAL(3,2) DEFAULT 0.00,
    member_since TIMESTAMPTZ DEFAULT NOW(),
    last_visit TIMESTAMPTZ NULL,
    last_login TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- Packages table
CREATE TABLE packages (
    package_id BIGSERIAL PRIMARY KEY,
    package_name VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    duration_hours INT NOT NULL,
    photos_count INT NOT NULL,
    features JSONB, -- Store package features as JSON array
    status VARCHAR(10) DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- Additional Services table
CREATE TABLE additional_services (
    service_id BIGSERIAL PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(20) DEFAULT 'other' CHECK (category IN ('makeup', 'hair', 'wardrobe', 'processing', 'other')),
    status VARCHAR(10) DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- ===========================================
-- BOOKING AND SALES TABLES
-- ===========================================

-- Bookings table
CREATE TABLE bookings (
    booking_id BIGSERIAL PRIMARY KEY,
    booking_number VARCHAR(20) UNIQUE NOT NULL,
    customer_id BIGINT NOT NULL,
    package_id BIGINT NOT NULL,
    session_date DATE NOT NULL,
    session_time TIME NOT NULL,
    status VARCHAR(15) DEFAULT 'pending' CHECK (status IN ('pending', 'confirmed', 'completed', 'cancelled', 'rescheduled')),
    total_amount DECIMAL(10,2) NOT NULL,
    deposit_amount DECIMAL(10,2) DEFAULT 0.00,
    deposit_paid BOOLEAN DEFAULT FALSE,
    special_requests TEXT,
    notes TEXT,
    created_by BIGINT, -- User who created the booking
    confirmed_by BIGINT, -- User who confirmed the booking
    cancelled_by BIGINT, -- User who cancelled the booking
    cancellation_reason TEXT,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW(),
    confirmed_at TIMESTAMPTZ NULL,
    completed_at TIMESTAMPTZ NULL,
    cancelled_at TIMESTAMPTZ NULL,

    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(package_id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (confirmed_by) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (cancelled_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Booking Services (junction table for additional services in bookings)
CREATE TABLE booking_services (
    booking_service_id BIGSERIAL PRIMARY KEY,
    booking_id BIGINT NOT NULL,
    service_id BIGINT NOT NULL,
    quantity INT DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES additional_services(service_id) ON DELETE RESTRICT,
    UNIQUE (booking_id, service_id)
);

-- Transactions/Payments table
CREATE TABLE transactions (
    transaction_id BIGSERIAL PRIMARY KEY,
    transaction_number VARCHAR(20) UNIQUE NOT NULL,
    booking_id BIGINT,
    customer_id BIGINT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(20) NOT NULL CHECK (payment_method IN ('cash', 'credit_card', 'debit_card', 'bank_transfer', 'paypal', 'other')),
    payment_status VARCHAR(10) DEFAULT 'pending' CHECK (payment_status IN ('pending', 'completed', 'failed', 'refunded')),
    transaction_type VARCHAR(20) DEFAULT 'booking' CHECK (transaction_type IN ('booking', 'deposit', 'full_payment', 'additional_service', 'refund')),
    payment_date TIMESTAMPTZ DEFAULT NOW(),
    processed_by BIGINT,
    notes TEXT,
    stripe_payment_id VARCHAR(255), -- For payment gateway integration
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW(),

    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE SET NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
    FOREIGN KEY (processed_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- ===========================================
-- GALLERY AND MEDIA TABLES
-- ===========================================

-- Galleries table (for customer photo galleries)
CREATE TABLE galleries (
    gallery_id BIGSERIAL PRIMARY KEY,
    booking_id BIGINT NOT NULL,
    gallery_name VARCHAR(100) NOT NULL,
    access_code VARCHAR(20) UNIQUE, -- For secure access
    expiry_date DATE,
    status VARCHAR(10) DEFAULT 'processing' CHECK (status IN ('processing', 'ready', 'expired')),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW(),

    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
);

-- Photos table
CREATE TABLE photos (
    photo_id BIGSERIAL PRIMARY KEY,
    gallery_id BIGINT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    original_filename VARCHAR(255),
    file_path VARCHAR(500) NOT NULL,
    file_size INT,
    width INT,
    height INT,
    is_featured BOOLEAN DEFAULT FALSE,
    status VARCHAR(10) DEFAULT 'uploaded' CHECK (status IN ('uploaded', 'editing', 'ready', 'archived')),
    uploaded_at TIMESTAMPTZ DEFAULT NOW(),
    edited_at TIMESTAMPTZ NULL,

    FOREIGN KEY (gallery_id) REFERENCES galleries(gallery_id) ON DELETE CASCADE
);

-- ===========================================
-- COMMUNICATION AND FEEDBACK TABLES
-- ===========================================

-- Messages/Communications table
CREATE TABLE messages (
    message_id BIGSERIAL PRIMARY KEY,
    customer_id BIGINT NOT NULL,
    booking_id BIGINT,
    sender_type VARCHAR(10) NOT NULL CHECK (sender_type IN ('customer', 'admin')),
    sender_id BIGINT, -- User ID if admin, Customer ID if customer
    subject VARCHAR(200),
    message TEXT NOT NULL,
    message_type VARCHAR(20) DEFAULT 'inquiry' CHECK (message_type IN ('inquiry', 'booking_confirmation', 'reminder', 'feedback', 'support')),
    status VARCHAR(10) DEFAULT 'sent' CHECK (status IN ('sent', 'read', 'replied')),
    sent_at TIMESTAMPTZ DEFAULT NOW(),
    read_at TIMESTAMPTZ NULL,

    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE SET NULL
);

-- Reviews/Feedback table
CREATE TABLE reviews (
    review_id BIGSERIAL PRIMARY KEY,
    customer_id BIGINT NOT NULL,
    booking_id BIGINT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW(),

    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
    UNIQUE (customer_id, booking_id)
);

-- ===========================================
-- SYSTEM AND LOGGING TABLES
-- ===========================================

-- System Settings table
CREATE TABLE system_settings (
    setting_id BIGSERIAL PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type VARCHAR(10) DEFAULT 'string' CHECK (setting_type IN ('string', 'integer', 'boolean', 'json')),
    description TEXT,
    updated_by BIGINT,
    updated_at TIMESTAMPTZ DEFAULT NOW(),

    FOREIGN KEY (updated_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Customer Display Images table (for admin-uploaded images shown in customer section)
CREATE TABLE customer_display_images (
    image_id BIGSERIAL PRIMARY KEY,
    image_name VARCHAR(255) NOT NULL,
    image_path VARCHAR(500) NOT NULL,
    alt_text VARCHAR(255),
    display_section VARCHAR(20) DEFAULT 'general' CHECK (display_section IN ('hero', 'gallery', 'carousel', 'about', 'general')),
    display_order INT DEFAULT 0,
    status VARCHAR(10) DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    uploaded_by BIGINT,
    uploaded_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW(),

    FOREIGN KEY (uploaded_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Activity Logs table
CREATE TABLE activity_logs (
    log_id BIGSERIAL PRIMARY KEY,
    user_id BIGINT,
    customer_id BIGINT,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMPTZ DEFAULT NOW(),

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE SET NULL
);

-- ===========================================
-- INDEXES FOR PERFORMANCE
-- ===========================================

-- Indexes for frequently queried columns
CREATE INDEX idx_customers_email ON customers(email);
CREATE INDEX idx_customers_status ON customers(status);
CREATE INDEX idx_customers_last_visit ON customers(last_visit);

CREATE INDEX idx_bookings_customer_id ON bookings(customer_id);
CREATE INDEX idx_bookings_session_date ON bookings(session_date);
CREATE INDEX idx_bookings_status ON bookings(status);
CREATE INDEX idx_bookings_booking_number ON bookings(booking_number);

CREATE INDEX idx_transactions_booking_id ON transactions(booking_id);
CREATE INDEX idx_transactions_customer_id ON transactions(customer_id);
CREATE INDEX idx_transactions_payment_status ON transactions(payment_status);
CREATE INDEX idx_transactions_payment_date ON transactions(payment_date);

CREATE INDEX idx_galleries_booking_id ON galleries(booking_id);
CREATE INDEX idx_galleries_access_code ON galleries(access_code);

CREATE INDEX idx_photos_gallery_id ON photos(gallery_id);
CREATE INDEX idx_photos_status ON photos(status);

CREATE INDEX idx_activity_logs_action ON activity_logs(action);
