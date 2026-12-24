<?php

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
        return "Records: $count\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->formatCsvRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->formatCsvRow(array_values($row));
    }

    private function formatCsvRow(array $values): string
    {
        return implode(',', array_map(
            static fn ($value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            $values
        ));
    }
}

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', array_map($this->escapeMarkdown(...), $columns)) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return "# {$this->title}\n\n$header\n$separator";
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map($this->escapeMarkdown(...), array_values($row))) . ' |';
    }

    private function escapeMarkdown(mixed $value): string
    {
        return str_replace('|', '\\|', (string) $value);
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if ($basename === '' || basename($basename) !== $basename) {
        throw new InvalidArgumentException('Report basename must be a file name without a path.');
    }

    $extension = $e->getFileExtension();
    if (!preg_match('/^[a-zA-Z0-9]+$/D', $extension)) {
        throw new InvalidArgumentException('Exporter returned an invalid file extension.');
    }

    $directory = __DIR__ . '/output';
    if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
        throw new RuntimeException("Unable to create output directory: $directory");
    }

    $path = "$directory/$basename.$extension";
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Unable to save report: $path");
    }

    return $path;
}
