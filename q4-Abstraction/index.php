<?php

declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain');
}

$rows = [
    ['Student ID' => '10987654', 'Name' => 'Zaragoza Philix', 'Score' => 85],
    ['Student ID' => '10987655', 'Name' => 'Kofi Owusu', 'Score' => 72],
    ['Student ID' => '10987656', 'Name' => 'Rin Uchiha', 'Score' => 64],
];

$date = date('Y-m-d');

$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows), "\n";
    echo 'Saved to: ', saveReport($exporter, $rows, 'lab_scores'), "\n\n";
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
