
<?php

require_once __DIR__ . "/Cars.php";

class CarsMatic extends Cars
{
    private $transmission;

    public function __construct($brand, $model, $year, $pricePerDay, $transmission)
    {
        parent::__construct($brand, $model, $year, $pricePerDay);

        $this->transmission = $transmission;
    }

    public function getTransmission()
    {
        return $this->transmission;
    }

    public function getCarInfo()
    {
        return parent::getCarInfo() . " - " . $this->transmission;
    }
}
