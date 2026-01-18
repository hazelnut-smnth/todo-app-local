<?php
// 加载 .env 文件  Load .env file
function loadEnv($path) {
    if (!file_exists($path)) {
        die("Error: .env file not found. Please copy .env.example to .env and configure it.");
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // 跳过注释  Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // 解析 KEY=VALUE  Parse KEY=VALUE
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        
        // 设置环境变量  Set environment variables
        putenv("$key=$value");
        $_ENV[$key] = $value;
    }
}

// 加载环境变量  Load environment variables
loadEnv(__DIR__ . '/.env');

// 数据库配置  Database configuration
define('DB_HOST', getenv('DB_HOST'));
define('DB_USER', getenv('DB_USER'));
define('DB_PASS', getenv('DB_PASS'));
define('DB_NAME', getenv('DB_NAME'));

// PDO 选项  PDO options
define('DB_OPTIONS', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

// 获取数据库连接的函数  Get database connection
function getDBConnection() {
    try {
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            DB_OPTIONS
        );
        return $conn;
    } catch(PDOException $e) {
        die("Database connection error: " . $e->getMessage());
    }
}
?>