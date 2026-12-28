//Pius Fiebor -22492681 Question 1 
<?php

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain');
}

function tryAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo "Record: {$record->studentId}, {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

echo "Valid scores\n";
tryAdd($record, 'DCIT 201', 85);
tryAdd($record, 'DCIT 203', 79.5);
tryAdd($record, 'MATH 223', 62);

echo "\nInvalid scores\n";
tryAdd($record, 'DCIT 205', 105);   // above 100
tryAdd($record, 'DCIT 201', 70);    // duplicate
tryAdd($record, 'dcit201', 70);     // bad format

echo "\nCourses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}
echo "\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    $record->scores['DCIT 201'] = 100;
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}
