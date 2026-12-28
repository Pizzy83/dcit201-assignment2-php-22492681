<?php

declare(strict_types=1);

require_once __DIR__ . '/payments.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain');
}

$methods = [
    new MobileMoney(Network::MTN, '0548882318'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('CalBank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount), "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal fees: GHS %.2f\n\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
