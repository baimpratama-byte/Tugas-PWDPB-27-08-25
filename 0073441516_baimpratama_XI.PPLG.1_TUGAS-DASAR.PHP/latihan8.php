//for
<?php
for ($i = 1; $i <= 5; $i++) {
 echo "Angka: $i <br>";
}
?>

//while
<?php
$i = 1;
while ($i <= 5) {
 echo "Angka: $i <br>";
 $i++;
}
?>

//foreach(untuk array)
<?php
$buah = array("apel", "jeruk",
"mangga");
foreach ($buah as $item) {
 echo $item . "<br>";
}
?>