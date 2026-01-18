<?php
// test.php - 测试配置是否正确

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>测试 To-Do List 配置</h1>";

// 测试1：检查 .env 文件
echo "<h2>1. 检查 .env 文件</h2>";
$envPath = __DIR__ . '/.env';
echo "路径: $envPath<br>";
echo "存在: " . (file_exists($envPath) ? '<span style="color:green">✓ 是</span>' : '<span style="color:red">✗ 否</span>') . "<br>";

if (file_exists($envPath)) {
    echo "<pre>" . htmlspecialchars(file_get_contents($envPath)) . "</pre>";
}

// 测试2：加载 config.php
echo "<h2>2. 加载 config.php</h2>";
try {
    require_once 'config.php';
    echo '<span style="color:green">✓ 加载成功</span><br>';
    echo "DB_HOST: " . DB_HOST . "<br>";
    echo "DB_USER: " . DB_USER . "<br>";
    echo "DB_NAME: " . DB_NAME . "<br>";
    echo "DB_PASS: " . str_repeat('*', strlen(DB_PASS)) . "<br>";
} catch (Exception $e) {
    echo '<span style="color:red">✗ 失败: ' . $e->getMessage() . '</span><br>';
    exit;
}

// 测试3：连接数据库
echo "<h2>3. 测试数据库连接</h2>";
try {
    $conn = getDBConnection();
    echo '<span style="color:green">✓ 数据库连接成功！</span><br>';
    
    // 测试4：查询数据
    echo "<h2>4. 查询数据</h2>";
    $sql = "SELECT COUNT(*) as count FROM todo";
    $stmt = $conn->query($sql);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "数据库中有 {$result['count']} 条任务<br>";
    
} catch (PDOException $e) {
    echo '<span style="color:red">✗ 数据库连接失败: ' . $e->getMessage() . '</span><br>';
}

echo "<h2>5. 所有测试完成！</h2>";
if (isset($conn)) {
    echo '<p style="color:green; font-weight:bold;">✓ 配置正确，可以正常使用！</p>';
} else {
    echo '<p style="color:red; font-weight:bold;">✗ 请检查数据库配置</p>';
}
?>