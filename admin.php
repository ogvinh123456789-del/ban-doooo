<?php
session_start();
// Kiểm tra quyền truy cập: Chưa đăng nhập thì chuyển về trang login
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị Tọa độ - CĐ Nghề Sóc Trăng</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; height: 100vh; margin: 0; }
        .form-panel { width: 360px; padding: 20px; background: #f4f6f9; border-right: 1px solid #ccc; display: flex; flex-direction: column; overflow-y: auto; }
        .admin-bar { display: flex; justify-content: space-between; align-items: center; background: #0056b3; color: #fff; padding: 10px 12px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
        .admin-bar a { color: #ffdddd; text-decoration: none; font-weight: bold; }
        .admin-bar a:hover { text-decoration: underline; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; font-size: 13px; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }
        #map { flex: 1; }
        .note { background: #fff3cd; padding: 10px; border-radius: 4px; font-size: 12px; margin-bottom: 15px; border: 1px solid #ffeeba; }
    </style>
</head>
<body>

<div class="form-panel">
    <div class="admin-bar">
        <span>👤 <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
        <a href="logout.php">Đăng xuất</a>
    </div>

    <h3 style="margin-top:0;">Thêm Địa Điểm Mới</h3>
    <div class="note">💡 <b>Hướng dẫn:</b> Click trực tiếp vào vị trí tòa nhà trên bản đồ bên phải để tự động lấy Vĩ độ và Kinh độ.</div>
    
    <form id="addForm">
        <div class="form-group">
            <label>Tên Khoa / Phòng ban *</label>
            <input type="text" id="ten" required placeholder="VD: Phòng Đào tạo">
        </div>
        <div class="form-group">
            <label>Phân loại khu vực</label>
            <select id="loai">
                <option value="hanh_chinh">Hành chính - Hiệu bộ</option>
                <option value="khoa_chuyen_mon">Khoa Chuyên môn - Xưởng</option>
                <option value="giang_duong">Giảng đường</option>
                <option value="tien_ich">Tiện ích - KTX</option>
            </select>
        </div>
        <div class="form-group">
            <label>Vĩ độ (Latitude) *</label>
            <input type="text" id="lat" required readonly>
        </div>
        <div class="form-group">
            <label>Kinh độ (Longitude) *</label>
            <input type="text" id="lng" required readonly>
        </div>
        <div class="form-group">
            <label>Mô tả chi tiết</label>
            <textarea id="mota" rows="3" placeholder="VD: Tầng 1 dãy A, làm việc giờ hành chính..."></textarea>
        </div>
        <button type="submit">Lưu vào Cơ sở dữ liệu</button>
    </form>
    <p style="margin-top: 15px; font-size: 13px;"><a href="index.php" style="color:#0056b3; text-decoration:none;">← Quay lại bản đồ chính</a></p>
</div>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const map = L.map('map').setView([9.5938, 105.9732], 18);
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 20
    }).addTo(map);

    let tempMarker = null;

    map.on('click', function(e) {
        const { lat, lng } = e.latlng;
        document.getElementById('lat').value = lat.toFixed(7);
        document.getElementById('lng').value = lng.toFixed(7);

        if (tempMarker) map.removeLayer(tempMarker);
        tempMarker = L.marker([lat, lng]).addTo(map).bindPopup("Vị trí đang chọn").openPopup();
    });

    document.getElementById('addForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const payload = {
            ten_dia_diem: document.getElementById('ten').value,
            loai_khu_vuc: document.getElementById('loai').value,
            vi_do: document.getElementById('lat').value,
            kinh_do: document.getElementById('lng').value,
            mo_ta: document.getElementById('mota').value
        };

        const res = await fetch('api/locations.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const result = await res.json();
        if (result.status === 'success') {
            alert('Đã thêm địa điểm thành công!');
            window.location.href = 'index.php';
        } else {
            alert('Lỗi: ' + result.message);
        }
    });
</script>
</body>
</html>