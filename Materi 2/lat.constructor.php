<?php
class Fruitt{
    
    public $name;
    
    public function __construct($name) {
        $this->name = $name;
    }


public function --destruct()
{
    return "Fruit destructed: " . $this->name;
    echo "pemanggilan destructor untuk buah: " . $this->name . 'dihancurkan!';
    }
}

$apple = [
    new Fruit("Apple"),
    new Fruit("Banana"),
    new Fruit("Mango"),
]