<!DOCTYPE html>
<html>
<head>
    <title>Student Cafeteria Billing System</title>
</head>
<body>

<?php

$studentName = "Abdur Rahaman Tashrif";
$studentID = "23-54785-3";
$choice = 2;
$quantity = 3;

switch($choice)
{
    case 1:
        $foodItem = "Burger";
        $price = 5;
        break;

    case 2:
        $foodItem = "Pizza";
        $price = 8;
        break;

    case 3:
        $foodItem = "Sandwich";
        $price = 4;
        break;

    case 4:
        $foodItem = "Coffee";
        $price = 3;
        break;

    default:
        $foodItem = "Invalid";
        $price = 0;
}

$subtotal = $price * $quantity;

if($subtotal >= 30)
{
    $discount = 20;
}
else if($subtotal >= 20)
{
    $discount = 10;
}
else
{
    $discount = 0;
}

$discountAmount = ($subtotal * $discount) / 100;

$finalBill = $subtotal - $discountAmount;

echo "<h2>UNIVERSITY CAFETERIA</h2>";
echo "<hr>";

echo "Student Name : " . $studentName . "<br>";
echo "Student ID : " . $studentID . "<br>";
echo "Food Item : " . $foodItem . "<br>";
echo "Price : $" . $price . "<br>";
echo "Quantity : " . $quantity . "<br><br>";

echo "<b>Ordered Items</b><br>";

for($i = 1; $i <= $quantity; $i++)
{
    echo "Item " . $i . " : " . $foodItem . "<br>";
}

echo "<br>";

echo "Subtotal : $" . $subtotal . "<br>";
echo "Discount : " . $discount . "%<br>";
echo "Discount Amount : $" . $discountAmount . "<br>";
echo "Final Bill : $" . $finalBill . "<br><br>";

echo "Thank you for visiting!";

?>

</body>
</html>