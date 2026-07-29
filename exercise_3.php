<?php
function budget() {
    $salary = 12500;
    $grocery = 2500;
    $bus_fare = 1050;
    $entertainment = 2000;
    $rem_balance = $salary - $grocery - $bus_fare - $entertainment;
    return "Amount remaining : " . $rem_balance;
}

echo budget();
echo "<br>";
 
$age = 77;
if ($age <= 12) {
  echo "You are child";
} elseif ($age >=13 && $age <=17) {
  echo "You are a teen";
} elseif ($age >=18 && $age <=64) {
  echo "You are a adult";
} else {
  echo "Go get your pension boyzin";
}
echo "<br>";

function simple_int() {
  $amount = 10000;
  $interest_rate = 0.05;
  $period = 3;
  $interest_amount = $amount * $interest_rate * $period;
  $total_amount = $amount + $interest_amount;
  echo "Simple Interest: R". $interest_amount;
  echo "<br>";
  echo "Total Return: R". $total_amount;
}
simple_int();
echo "<br>";

$voter_age = 21;
if ($voter_age >= 18 && $voter_age <=35) {
  echo "You are eligible to vote";
} else {
  echo "Not eligible to vote";
}

echo "<br>";

echo '<form method="post">';
echo 'Enter purchase amount: <input type="number" name="purchase_amount" step="0.01" required><br>';
echo '<input type="submit" value="Calculate">';
echo '</form>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $purchase_amount = $_POST['purchase_amount'];

    if ($purchase_amount > 1000) {
        $discount_rate = 0.10;
    } elseif ($purchase_amount >= 500 && $purchase_amount <= 999) {
        $discount_rate = 0.05;
    } elseif ($purchase_amount >= 250 && $purchase_amount <= 499) {
        $discount_rate = 0.02;
    } else {
        $discount_rate = 0;
    }

    $discount_amount = $purchase_amount * $discount_rate;
    $total_after_discount = $purchase_amount - $discount_amount;
    echo "Discount Amount: R" . $discount_amount . "<br>";
    echo "Amount to Pay: R" . $total_after_discount;
}

?>