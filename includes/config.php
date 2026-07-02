<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'restore_holistic');
define('DB_USER', 'root');
define('DB_PASS', '');

// Cloudinary config
define('CLOUDINARY_CLOUD_NAME', 'dylubxgoj');
define('CLOUDINARY_API_KEY',    '176244999446686');
define('CLOUDINARY_API_SECRET', 'LklVPBqOy5vdDt602sDwvnJDZv4');

// Stripe
define('STRIPE_SECRET_KEY', 'sk_test_YOUR_STRIPE_SECRET_KEY'); // Replace before going live
 

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', password_hash('changeme123', PASSWORD_DEFAULT)); // Change before deploy

// Session timeout (seconds)
define('SESSION_TIMEOUT', 3600);