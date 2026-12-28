<?php
declare(strict_types=1);

// Name: Owusu-Afari Lois Afaribea
// Student ID: 22457456
// Question 4: Abstraction

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "md";
    }

    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";
        $header .= "| " . implode(" | ", $columns) . " |\n";
        $header .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map("strval", $row)) . " |";
    }
}
