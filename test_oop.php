<?php

require_once __DIR__ . "/classes/CarsMatic.php";

try {

    // Membuat objek mobil
    $car = new CarsMatic(
        "Toyota",
        "Avanza",
        2023,
        350000,
        "Automatic"
    );

    echo "<h2>Pengujian OOP ZeinRentCar</h2>";

    echo "Informasi mobil: " . $car->getCarInfo() . "<br>";

    echo "Brand: " . $car->getBrand() . "<br>";

    echo "Model: " . $car->getModel() . "<br>";

    echo "Tahun: " . $car->getYear() . "<br>";

    echo "Transmisi: " . $car->getTransmission() . "<br>";

    echo "Harga per hari: Rp" .
        number_format($car->getPricePerDay(), 0, ',', '.') . "<br>";

    $total = $car->calculateRental(3);

    echo "Lama sewa: 3 hari<br>";

    echo "<strong>Total sewa: Rp" .
        number_format($total, 0, ',', '.') . "</strong>";

} catch (Exception $e) {

    echo "Terjadi kesalahan: " . $e->getMessage();

}
