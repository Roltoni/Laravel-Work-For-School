<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    private $name;
    private $year;
    private $totalDistance;

    public function __construct($name,$year,$totalDistance) 
    {
        $this->name = $name;
        $this->year = $year;
        $this->totalDistance = $totalDistance;
    }
    public function drive($distance)
    {
        $this->totalDistance+=$distance;
    }
    public static function create($dati){
        return new self(
            $dati['name'],
            $dati['year'],
            $dati['totalDistance']
        );
    }
    public function getName()
    {
        return $this->name;
    }
                    
    public function getYear()
    {
        return $this->year;
    }
    public function getTotalDistance()
    {
        return $this->totalDistance;
    }
}

