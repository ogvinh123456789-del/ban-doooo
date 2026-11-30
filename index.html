<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bản đồ Số - Trường Cao đẳng Nghề Sóc Trăng</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { display: flex; height: 100vh; overflow: hidden; }
        #sidebar { width: 350px; background: #fff; border-right: 1px solid #ddd; display: flex; flex-direction: column; z-index: 1000; }
        .header { background: #0056b3; color: #fff; padding: 15px; }
        .header h2 { font-size: 16px; margin-bottom: 4px; }
        .header p { font-size: 12px; opacity: 0.9; }
        .search-box { padding: 12px; border-bottom: 1px solid #eee; display: flex; flex-direction: column; gap: 8px; }
        .search-box input, .search-box select { padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        #location-list { flex: 1; overflow-y: auto; padding: 10px; }
        .loc-item { padding: 12px; border: 1px solid #eee; border-radius: 6px; margin-bottom: 8px; cursor: pointer; transition: 0.2s; }
        .loc-item:hover { background: #f0f7ff; border-color: #0056b3; }
        .loc-item h4 { color: #0056b3; font-size: 15px; margin-bottom: 4px; }
        .loc-item p { font-size: 13px; color: #555; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 11px; border-radius: 3px; background: #e2e8f0; margin-bottom: 5px; }
        #map { flex: 1; height: 100%; }
        
        /* Khu vực nút điều hướng Quản trị / Đăng nhập / Đăng ký */
        .admin-link {
            padding: 12px;
            background: #f8f9fa;
            border-top: 1px solid #ddd;
            display: flex;
            flex-direction: column;
            gap: 8px;
            text-align: center;
            font-size: 13px;
        }
        .admin-link a.main-admin {
            color: #0056b3;
            text-decoration: none;
            font-weight: bold;
        }
        .auth-buttons {
            display: flex;
            gap: 8px;
        }
        .auth-buttons a {
            flex: 1;
            padding: 8px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            color: #fff;
            text-align: center;
            transition: opacity 0.2s;
        }
        .auth-buttons a:hover { opacity: 0.9; }
        .btn-login { background: #0056b3; }
        .btn-register { background: #a2f3cd; }
    </style>
</head>
<body>

<div id="sidebar">
    <div class="header">
        <h2>TRƯỜNG CAO ĐẲNG NGHỀ SÓC TRĂNG</h2>
        <p>176 Nam Kỳ Khởi Nghĩa, P.7, TP. Sóc Trăng</p>
    </div>
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Tìm khoa, phòng ban, xưởng...">
        <select id="typeFilter">
            <option value="">-- Tất cả khu vực --</option>
            <option value="hanh_chinh">Khu Hành chính - Hiệu bộ</option>
            <option value="khoa_chuyen_mon">Khoa Chuyên môn - Xưởng</option>
            <option value="giang_duong">Giảng đường</option>
            <option value="tien_ich">Tiện ích - KTX</option>
        </select>
    </div>
    <div id="location-list"></div>
    <div class="admin-link">
        <a href="admin.php" class="main-admin">+ Quản trị & Cập nhật tọa độ</a>
        <div class="auth-buttons">
            <a href="login.php" class="btn-login">Đăng nhập</a>
            <a href="register.php" class="btn-register">Đăng ký</a>
        </div>
    </div>
</div>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Tọa độ trung tâm Trường CĐ Nghề Sóc Trăng
    const schoolCenter = [9.5938, 105.9732];
    const map = L.map('map').setView(schoolCenter, 18);

    // Lớp bản đồ vệ tinh kết hợp đường phố (Esri World Imagery + OpenStreetMap)
    const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 20, attribution: '© OpenStreetMap'
    }).addTo(map);

    const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 20, attribution: '© Esri'
    });

    L.control.layers({ "Bản đồ đường phố": osm, "Bản đồ vệ tinh": satellite }).addTo(map);

    let markers = [];
    const typeLabels = {
        'hanh_chinh': 'Hành chính',
        'khoa_chuyen_mon': 'Khoa / Xưởng',
        'giang_duong': 'Giảng đường',
        'tien_ich': 'Tiện ích'
    };

    async function loadLocations() {
        const search = document.getElementById('searchInput').value;
        const type = document.getElementById('typeFilter').value;
        const res = await fetch(`api/locations.php?search=${encodeURIComponent(search)}&type=${type}`);
        const data = await res.json();

        // Xóa marker cũ
        markers.forEach(m => map.removeLayer(m));
        markers = [];

        const listEl = document.getElementById('location-list');
        listEl.innerHTML = '';

        data.forEach(loc => {
            const lat = parseFloat(loc.vi_do);
            const lng = parseFloat(loc.kinh_do);

            // Tạo Marker trên bản đồ
            const marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup(`
                <b>${loc.ten_dia_diem}</b><br>
                <small>${loc.mo_ta}</small><br><br>
                <a href="https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}" target="_blank" style="color:#0056b3;">
                    🧭 Chỉ đường tới đây (Google Maps)
                </a>
            `);
            markers.push(marker);

            // Render ra danh sách bên trái
            const item = document.createElement('div');
            item.className = 'loc-item';
            item.innerHTML = `
                <span class="badge">${typeLabels[loc.loai_khu_vuc] || 'Khác'}</span>
                <h4>${loc.ten_dia_diem}</h4>
                <p>${loc.mo_ta}</p>
            `;
            item.onclick = () => {
                map.flyTo([lat, lng], 19);
                marker.openPopup();
            };
            listEl.appendChild(item);
        });
    }

    document.getElementById('searchInput').addEventListener('input', loadLocations);
    document.getElementById('typeFilter').addEventListener('change', loadLocations);

    // Khởi chạy lần đầu
    loadLocations();
</script>
</body>
</html>