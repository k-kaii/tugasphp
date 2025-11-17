<!DOCTYPE html>
<html>
<head>
    <title>Bilangan Genap</title>
</head>
<body>

<h3>Bilangan Genap 1 sampai 10</h3>

<?php
for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        echo "$i<br>";
    }
}
?>

</body>
</html>
