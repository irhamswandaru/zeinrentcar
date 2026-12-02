<?php

class Cars
{
    // Encapsulation: properti dibuat private
    private $brand;
    private $model;
    private $year;
    private $pricePerDay;

    // Constructor
    public function __construct($brand, $model, $year, $pricePerDay)
    {
        if (empty($brand) || empty($model)) {
            throw new Exception("Brand dan model mobil wajib diisi.");
        }

        if ($year < 1900 || $year > date("Y") + 1) {
            throw new Exception("Tahun mobil tidak valid.");
        }

        if ($pricePerDay <= 0) {
            throw new Exception("Harga sewa harus lebih dari nol.");
        }

        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
        $this->pricePerDay = $pricePerDay;
    }

    // Getter untuk mengambil data
    public function getBrand()
    {
        return $this->brand;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function getPricePerDay()
    {
        return $this->pricePerDay;
    }

    // Menghitung total harga sewa
    public function calculateRental($days)
    {
        if ($days <= 0) {
            throw new Exception("Jumlah hari harus lebih dari nol.");
        }

        return $this->pricePerDay * $days;
    }

    // Menampilkan informasi mobil
    public function getCarInfo()
    {
        return $this->brand . " " . $this->model .
            " (" . $this->year . ")";
    }
}
