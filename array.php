<?php 
    //associative array to store country capitals
    $capitals = [ 
        "Cambodia" => "Phnom Penh", 
        "Thailand" => "Bangkok", 
        "Vietnam" => "Hanoi" 
    ]; 
 
    echo $capitals["Cambodia"]; // លទធផលគឺ "Phnom Penh" 



// Create a multidimensional array to store product information
    $products = [ 
        ["Iphone", 1200, "In Stock"], 
        ["Samsung", 900, "Out of Stock"], 
        ["Oppo", 500, "In Stock"] 
    ];

    echo $products[0][0]; // Output: Iphone
    echo $products[1][1]; // Output: 900
    echo $products[2][2]; // Output: In Stock


    //use for(the classic way)
    $fruits = ["Apple", "Banana", "Cherry"]; 
    for ($i = 0; $i < count($fruits); $i++) { 
    echo "ែផេឈីទី $i គឺ៖ " . $fruits[$i] . "<br>"; 
    } 


    //use foreach(the modern way)
      $prices = ["Iphone" => 1200, "Ipad" => 800]; 
    foreach ($prices as $item => $cost) { 
        echo "ទំនិញ៖ $item | តៃម៖ $cost $<br>"; 
    } 
?> 
?>