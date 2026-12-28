<?php

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Number of records: $count. " . $this->stamp($this->date);
    }

    // The fixed steps: header, rows, footer
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export.');
        }

        $lines = [$this->formatHeader(array_keys(reset($rows)))];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->toCsv($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsv($row);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    // Quotes any value that contains a comma or a quote
    private function toCsv(array $values): string
    {
        $cells = array_map(function ($value): string {
            $value = (string) $value;
            return preg_match('/[",\r\n]/', $value)
                ? '"' . str_replace('"', '""', $value) . '"'
                : $value;
        }, $values);

        return implode(',', $cells);
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(fn ($value): string => str_replace('|', '\|', (string) $value), $row);

        return '| ' . implode(' | ', $cells) . ' |';
    }

    // A blank line keeps the footer out of the table
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';

    if (!is_dir($folder) && !mkdir($folder, 0775, true)) {
        throw new RuntimeException('Could not create the output folder.');
    }

    $path = "$folder/$basename." . $e->getFileExtension();

    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not save $path.");
    }

    return $path;
}
