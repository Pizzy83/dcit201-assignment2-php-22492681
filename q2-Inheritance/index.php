//Pius Fiebor -22492681 Question 2
<?php

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

// Plain text, so line breaks also show in a browser.
header('Content-Type: text/plain');

$rice    = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-12-31');
$yoghurt = new FoodItem('Strawberry Yoghurt', 12.00, 'FD-002', '2026-11-30');
$kettle  = new ElectronicItem('Electric Kettle', 150.00, 'EL-001', 12);
$phone   = new SmartPhone('Tecno Spark', 1800.00, 'PH-001', 12, 128);

foreach ([$rice, $yoghurt, $kettle, $phone] as $product) {
    echo $product->getSummary(), PHP_EOL;
}

echo PHP_EOL;
$today = date('Y-m-d');
foreach ([$rice, $yoghurt] as $food) {
    echo $food->getSku(), ': ', $food->isExpired($today) ? 'Expired' : 'Not expired', PHP_EOL;
}

$phone->applyDiscount(10);
echo PHP_EOL, 'After 10% discount:', PHP_EOL, $phone->getSummary(), PHP_EOL, PHP_EOL;

echo 'SmartPhone is a Product: ', $phone instanceof Product ? 'Yes' : 'No', PHP_EOL;

$class = get_class($phone);
echo $class;
while ($class = get_parent_class($class)) {
    echo ' -> ', $class;
}
echo PHP_EOL;
