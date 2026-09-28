<?php
/**
 * Application Configuration Template
 * Bangladeshi Food & Grocery E-Commerce Platform
 * Optimized for Hostinger Shared Hosting (cPanel / hPanel)
 */

return [
    // Application Information
    'app_name' => 'Nafro BD - Always Pure',
    'app_env' => 'production', // 'development' or 'production'
    'app_debug' => false,      // Set to true only during development
    'app_url' => 'https://nafrobd.com', // Must match your Hostinger domain
    'timezone' => 'Asia/Dhaka',
    'currency' => 'BDT',
    'currency_symbol' => '৳',

    // Database Credentials (from Hostinger MySQL Databases)
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'u123456789_nafro', // Hostinger database name format
        'username' => 'u123456789_user',     // Hostinger MySQL username
        'password' => 'YourStrongDbPassword#123',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ]
    ],

    // Session Configuration
    'session' => [
        'name' => 'NAFRO_SESSID',
        'lifetime' => 86400 * 7, // 7 days
        'path' => '/',
        'domain' => '',
        'secure' => true,        // Set true for HTTPS (recommended on Hostinger SSL)
        'httponly' => true,
        'samesite' => 'Lax',     // 'Lax' or 'Strict'
    ],

    // Security Settings
    'security' => [
        'csrf_token_name' => '_token',
        'max_login_attempts' => 5,
        'lockout_time_seconds' => 900, // 15 minutes
        'encryption_key' => 'nafro_ecom_key_replace_with_random_string_32chars',
    ],

    // Uploads Configuration
    'uploads' => [
        'max_file_size' => 5 * 1024 * 1024, // 5MB
        'allowed_types' => ['image/jpeg', 'image/png', 'image/webp'],
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
        'storage_path' => dirname(__DIR__) . '/uploads/',
        'public_url' => '/uploads/',
    ],

    // Default E-commerce Settings
    'defaults' => [
        'delivery_charge_inside_dhaka' => 60.00,
        'delivery_charge_outside_dhaka' => 120.00,
        'free_delivery_min_amount' => 1500.00,
        'bkash_personal_number' => '01553777879',
        'whatsapp_number' => '8801553777879',
        'support_phone' => '01553-777879',
        'support_email' => 'info.nafrobd@gmail.com',
    ],
];
