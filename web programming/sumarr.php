<?php
$num=[5,3,6,10,9];
echo "array : <br>";
for($i=0;$i<5;$i++){ 
	echo $num[$i]."<br>";
      }
echo "numbers divisible by 5 :";
for($i=0;$i<5;$i++){ 
  if($num[$i]%5==0){
     echo $num[$i]."<br>";
}
}
$gr=$num[0];
for($i=0;$i<5;$i++){ 
  if($num[$i]>$gr){
	$gr=$num[$i];
}
}
echo "greatest = ".$gr;
?>