<?php
// ===========================================
//  LEVELING SYSTEM MODULE
//  Dùng để: lấy thông tin tu luyện, cấp độ, exp...
// ===========================================

// Load DB
require_once __DIR__ . "/../config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===========================
// 1) DANH SÁCH HỆ TU LUYỆN
// ===========================
$cultivation_systems = [
    "None",
    "Tu tiên",
    "Game",
    "Ma Vương",
    "Pháp sư",
    "Tinh không"
];

// ===========================
// 2) HÀM LẤY THÔNG TIN LEVEL
// ===========================
function getUserLevelData($user_id, $conn) {
    $query = $conn->prepare("SELECT * FROM user_levels WHERE user_id = ?");
    $query->execute([$user_id]);
    $data = $query->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        // Nếu chưa có dữ liệu → tạo mới
        $query = $conn->prepare("
            INSERT INTO user_levels (user_id, system_type, level, exp) 
            VALUES (?, 'None', 0, 0)
        ");
        $query->execute([$user_id]);

        return [
            "system_type" => "None",
            "level" => 0,
            "exp" => 0
        ];
    }

    return $data;
}

// ===========================
// 3) TÍNH EXP CẦN ĐỂ LÊN LEVEL
// ===========================
function expRequired($level) {
    if ($level <= 0) return 100;
    return 100 + ($level * 50); // Mỗi level tăng 50 EXP
}

// ===========================
// 4) TÍNH TIẾN ĐỘ LÊN LEVEL (%)
// ===========================
function levelProgress($exp, $level) {
    $required = expRequired($level);

    return min(100, floor(($exp / $required) * 100));
}

// ===========================
// 5) HÀM UPDATE EXP
// ===========================
function addExp($user_id, $amount, $conn) {
    $info = getUserLevelData($user_id, $conn);

    $newExp = $info["exp"] + $amount;
    $level = $info["level"];
    $system = $info["system_type"];

    // Nếu hệ = None thì EXP cũng vô nghĩa
    if ($system === "None") {
        return [
            "level" => $level,
            "exp" => $newExp,
            "system_type" => "None"
        ];
    }

    // Check lên cấp
    while ($newExp >= expRequired($level)) {
        $newExp -= expRequired($level);
        $level++;
    }

    // Cập nhật DB
    $update = $conn->prepare("
        UPDATE user_levels SET level = ?, exp = ? WHERE user_id = ?
    ");
    $update->execute([$level, $newExp, $user_id]);

    return [
        "level" => $level,
        "exp" => $newExp,
        "system_type" => $system
    ];
}
?>
