<?php
$firstname = $_POST["name1"];
$secondname = $_POST["name2"];
$len1=strlen($firstname);
$len2=strlen($secondname);
$totlallen=$len1+$len2;
if ($len1>$len2){
	$totlallen = $totlallen -5;
} else {
	$totlallen=$totlallen +3 ;
}
$totlallen = $totlallen *42;
$totlallen = $totlallen /100;
if ($totlallen>10){
	$totlallen=10;
}else {
	$totlallen = round($totlallen);
}
print("$firstname $secondname $totlallen")
?>