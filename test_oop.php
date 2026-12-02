<?php

class Mobil
{
    public $nama;

    public function __construct($nama)
    {
        $this->nama = $nama;
    }

    public function tampilkan()
    {
        return "Mobil: " . $this->nama;
    }
}

$mobil = new Mobil("Toyota Avanza");

echo $mobil->tampilkan();

?>