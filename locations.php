<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

// Lấy danh sách địa điểm (Công khai cho sinh viên/khách xem)
if ($method === 'GET') {
    $search = $_GET['search'] ?? '';
    $type = $_GET['type'] ?? '';

    $sql = "SELECT * FROM dia_diem WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $sql .= " AND (ten_dia_diem LIKE :search OR mo_ta LIKE :search)";
        $params[':search'] = "%$search%";
    }
    if (!empty($type)) {
        $sql .= " AND loai_khu_vuc = :type";
        $params[':type'] = $type;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll());
    exit;
}

// Thêm địa điểm mới (Bắt buộc phải có Session Admin)
if ($method === 'POST') {
    if (!isset($_SESSION['admin_id'])) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Bạn chưa đăng nhập quyền quản trị!']);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['ten_dia_diem']) || empty($data['vi_do']) || empty($data['kinh_do'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Thiếu thông tin bắt buộc']);
        exit;
    }

    $sql = "INSERT INTO dia_diem (ten_dia_diem, loai_khu_vuc, mo_ta, vi_do, kinh_do) 
            VALUES (:ten, :loai, :mota, :lat, :lng)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':ten'  => htmlspecialchars($data['ten_dia_diem']),
        ':loai' => $data['loai_khu_vuc'] ?? 'tien_ich',
        ':mota' => htmlspecialchars($data['mo_ta'] ?? ''),
        ':lat'  => (float)$data['vi_do'],
        ':lng'  => (float)$data['kinh_do']
    ]);

    echo json_encode(['status' => 'success', 'id' => $pdo->lastInsertId()]);
    exit;
}