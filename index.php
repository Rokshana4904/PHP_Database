<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db = 'mydb';
    $conn="";
    $conn= mysqli_connect($host, $user, $pass, $db);
    for ($i=0; $i < 5; $i++) { 
        for ($j=0; $j < $i; $j++) {
            echo "*";
        }
        echo "<br/>";
    }

    function sum($x,$y){
        $z=$x+$y;
        return $z;
    }
    function sub($a,$b){
        $c=$a-$b;
        return $c;
    }
    function mul($a1,$b1){
        $c1=$a1*$b1;
        return $c1;
    }
    function div($x1,$y1){
        $z1=$x1/$y1;
        return $z1;
    }
    echo "Sum = " .sum(5,10) . "<br/>";
    echo "Sub = " .sub(25,10) . "<br/>";
    echo "Sum = " .mul(20,10) . "<br/>";
    echo "Sum = " .div(4,2) . "<br/>";
    ?>
    <form action="welcome.php" method="post">
        Name: <input type="text" name="name"><br>
        E-mail: <input type="text" name="email"><br>
        <input type="submit">
    </form>
</body>
</html>