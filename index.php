`<?php echo "I like pizza"; ?>`. 
<!DOCTYPE html>
<html>
<body>
    <button>Order a pizza</button>
</body>
</html>

<?php
$name = "Bro";
$age = 21;
$price = 4.99;
$is_online = false;
echo "Hello {$name}<br>";
echo "You are {$age} years old<br>";
?>

<?php
$x = 10;
$y = 2;
$z = $x + $y;
echo $z; // 12
$counter = 0;
$counter++;
echo $counter; // 1
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    echo "Username: {$username}<br>";
}
?>
