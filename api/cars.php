<?php

header("Content-Type: application/json");

require_once "../koneksi.php";

// Mengambil semua data mobil
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $query = "SELECT * FROM cars ORDER BY car_id DESC";

    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Gagal mengambil data mobil"
        ]);

        exit;
    }

    $cars = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $cars[] = $row;
    }

    echo json_encode([
        "success" => true,
        "message" => "Data mobil berhasil diambil",
        "data" => $cars
    ], JSON_PRETTY_PRINT);
}

// Menambahkan mobil baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $input = json_decode(file_get_contents("php://input"), true);

    $brand = $input['brand'] ?? '';
    $model = $input['model'] ?? '';
    $plate_number = $input['plate_number'] ?? '';
    $color = $input['color'] ?? '';
    $year = $input['year'] ?? '';
    $price_per_day = $input['price_per_day'] ?? '';
    $status = $input['status'] ?? 'available';
    $image = $input['image'] ?? 'no-image.jpg';

    if (
        !$brand || !$model || !$plate_number ||
        !$year || !$price_per_day
    ) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Data wajib belum lengkap"
        ]);

        exit;
    }

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO cars
        (brand, model, plate_number, color, year,
        price_per_day, status, image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssidss",
        $brand,
        $model,
        $plate_number,
        $color,
        $year,
        $price_per_day,
        $status,
        $image
    );

    if (mysqli_stmt_execute($stmt)) {
        http_response_code(201);

        echo json_encode([
            "success" => true,
            "message" => "Mobil berhasil ditambahkan",
            "car_id" => mysqli_insert_id($koneksi)
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Gagal menambahkan mobil"
        ]);
    }

    mysqli_stmt_close($stmt);
}


// Mengubah data mobil
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    $input = json_decode(file_get_contents("php://input"), true);

    $car_id = $input['car_id'] ?? 0;
    $brand = $input['brand'] ?? '';
    $model = $input['model'] ?? '';
    $plate_number = $input['plate_number'] ?? '';
    $color = $input['color'] ?? '';
    $year = $input['year'] ?? '';
    $price_per_day = $input['price_per_day'] ?? '';
    $status = $input['status'] ?? 'available';
    $image = $input['image'] ?? 'no-image.jpg';

    if (
        !$car_id || !$brand || !$model || !$plate_number ||
        !$year || !$price_per_day
    ) {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Data tidak lengkap"
        ]);

        exit;
    }

    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE cars SET
        brand=?, model=?, plate_number=?, color=?,
        year=?, price_per_day=?, status=?, image=?
        WHERE car_id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssssdssi",
        $brand,
        $model,
        $plate_number,
        $color,
        $year,
        $price_per_day,
        $status,
        $image,
        $car_id
    );

    if (mysqli_stmt_execute($stmt)) {

        echo json_encode([
            "success" => true,
            "message" => "Data mobil berhasil diperbarui"
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Gagal memperbarui mobil"
        ]);
    }

    mysqli_stmt_close($stmt);
}


// Menghapus data mobil
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

    $input = json_decode(file_get_contents("php://input"), true);

    $car_id = $input['car_id'] ?? 0;

    if (!$car_id || !filter_var($car_id, FILTER_VALIDATE_INT)) {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "ID mobil tidak valid"
        ]);

        exit;
    }

    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM cars WHERE car_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $car_id);

    if (mysqli_stmt_execute($stmt)) {

        if (mysqli_stmt_affected_rows($stmt) > 0) {

            echo json_encode([
                "success" => true,
                "message" => "Mobil berhasil dihapus"
            ]);

        } else {

            http_response_code(404);

            echo json_encode([
                "success" => false,
                "message" => "Mobil tidak ditemukan"
            ]);
        }

    } else {

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Gagal menghapus mobil"
        ]);
    }

    mysqli_stmt_close($stmt);
}


?>