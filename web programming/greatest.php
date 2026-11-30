<?php
$a=50;
$b=20;
$c=10;
if($a>$b && $a>$c){
	echo "a is greatest<br>";
	if($a%3==0){
		echo "a is divisible by 3<br>";
}
if($a%5==0){
		echo "a is divisible by 5<br>";
}

}
elseif($b>$c){
	echo "b is greatest<br>";
if($b%3==0){
		echo "b is divisible by 3<br>";
}
if($b%5==0){
		echo "b is divisible by 5<br>";
}

}
else{
echo "c is greatest<br>";
if($c%3==0){
		echo "c is divisible by 3<br>";
}
if($c%5==0){
		echo "c is divisible by 5<br>";
}

}
if($a<$b && $a<$c){
	echo "a is smallest<br>";
}
elseif($b<$c){
	echo "b is smallest<br>";
}
else{
echo "c is smallest<br>";
}

?>