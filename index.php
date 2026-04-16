<?php

class Company {

    public $name;
    public $location;
    public $tot_employees;
    public  static $avg_salary = 1500;
    public static $total = 0;

  
    public static $total_absolute_spending = 0;

    public function __construct($nome, $sede, $dipendenti = 0) {
        $this->name = $nome;
        $this->location = $sede;
        $this->tot_employees = $dipendenti;
    }


public function checkIfGreater($int1, $int2){
    if($int > $int2){
         return true;
    }
    return false;
}

public function printCheckEmployees($num = 0){
    if($this ->checkIfGreater($this ->tot_employees, $num)){
        echo "l'azienda $this ->name con sede in $this ->location  ha $this ->tot_employees dipendenti. \n";
    }else{
         echo "l'azienda $this ->name con sede in $this ->location  non ha abbastanza dipendenti \n";
    }
}

public function calculateAnnualCost($int){
    return $this ->tot_employees * (self::$avg_salary * $int);
}
public function printCalculatedAnnualCost($month = 12){
    echo "------$this->name--------\n";
    echo "il costo annuale dell'ufficio $this->name è di " .this->calculatedAnnualCost($month) . "euro \n";
}
public function calculateProgressiveCost($month = 12){
    return self::$total += $this->calculateAnnualCost($month);
}
public static function printCalculatedFinalCost(){
    echo "l'azienda' ha una previsione di spesa pari a " . self::$total . "\n";
}
}
$company1 = new Company ('Aulab', 'Italia', 50);
$company2 = new Compnay ('Gibson', 'America', 5);
$company1 ->printCheckEmployees();
$company2 ->printCheckEmployees();
$company2->calculatedProgressiveCost();
//$company1 ->printCalculatedAnnualCost();
//$company1 ->printCheckEmployees();
$company1->calculatedProgressiveCost();
Compnay::printCalculatedFinalTotal();









  