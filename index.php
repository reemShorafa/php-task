<?php
 
// Task1

echo"<br>Task1:   <br>";
echo "Abselute value of -20 : " . abs(-20) . "<br>";
echo "Rounding the  2.54 to 1 decimal place : " . round(2.54,1) . "<br>";
echo " pi  :  " .  pi () ."<br>";
echo " min value at group of numbers  is: " . min(10,2,5,78,49) . "<br>";



echo"<br>";


// Task2
echo" <br>Task2:   <br>";
define("MESSAGE","Hello World ");
echo MESSAGE;

 
echo"<br>";


// Task3
echo" <br>Task3:   <br>";
echo __DIR__ . "<br>";
echo __FILE__ . "<br>";





// Task4
echo" <br>Task4:   <br>";

$a =10;
$b=2;
echo "10+2= "  . $a+$b ."<br>";
echo "10-2= "  . $a-$b ."<br>";
echo "10*2= "  . $a*$b ."<br>"; 
echo "10/2= "  . $a/$b ."<br>";
echo "10 mod 2= "  . $a%$b ."<br>";
echo "10^2= "  . $a**$b ."<br>"; 

echo "is  10==2 ? "  ."<br>" . var_dump($a==$b) ."<br>";
echo "is  10!=2 ? "  ."<br>" .  var_dump($a!=$b)."<br>";
echo "is  10<=2 ? "  ."<br>" . var_dump($a<=$b)."<br>";
echo "is  10>=2 ? "  ."<br>" .var_dump ($a>=$b)."<br>";
echo "is  10===2 ? "  ."<br>" .var_dump($a===$b) ."<br>";
echo "is  10!==2 ? "  ."<br>" .var_dump($a!==$b) ."<br>";

echo " increament of 10 : " . ++$a ."<br>";
--$a;
echo " increament of 2 : " . ++$b ."<br>";
--$b;
echo " decreament of 10 : " . --$a ."<br>";
echo " decreament of 2 : " . --$b ."<br>";
              




// Task5
echo" <br>Task5:   <br>";
$str="Hello World";
if(strlen($str)>=7){
    echo" accepted value" ."<br>";
}else{
    echo "rejected value "."<br>";
}






// Task6
echo" <br>Task6:   <br>";
function arr($arr){
    for($i=0; $i<count($arr) ;$i++){
        echo $arr[$i]."<br>";
    }
}
echo " indexed array: " ."<br>";
$indexed=["Java","Pyton","php","html"];
echo arr($indexed);

sort($indexed);
echo " sorted array: "."<br>";
echo arr($indexed);

rsort($indexed);
echo " rsorted array: "."<br>";
echo arr($indexed);

$associative =["a"=>"ahmed","b"=>"baraa","c"=>"saad"];
echo " associative array: " ."<br>";
foreach($associative as $x=>$x_value){
    echo "value: " .$x_value."<br>";
}
echo " associative array with keys: " ."<br>";
foreach($associative as $x=>$x_value){
    echo "key: ".$x. "  value: " .$x_value."<br>";
}

// Task7
echo" <br>Task7:   <br>";

function isEven($num){
    if($num%2==0){
        return true; 
    }else{
        return false;
    }
}
echo " 7 is even ? " .  var_dump(isEven(7));





?>