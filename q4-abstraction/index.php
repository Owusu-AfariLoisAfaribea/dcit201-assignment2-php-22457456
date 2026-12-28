<?php
declare(strict_types=1);

// Name: Owusu-Afari Lois Afaribea
// Student ID: 22457456
// Question 4: Abstraction Testing

require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . "/output";

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . "." . $exporter->getFileExtension();
    $filePath = $outputDirectory . "/" . $filename;

    file_put_contents($filePath, $exporter->export($rows));

    return $filePath;
}

echo "REPORT ABSTRACTION TEST\n";
echo "-----------------------\n\n";

// Sample records
$rows = [
    ["Name" => "Ama", "Course" => "DCIT 201", "Score" => 85],
    ["Name" => "Kojo", "Course" => "DCIT 202", "Score" => 78],
    ["Name" => "Abena", "Course" => "MATH 101", "Score" => 65]
];

// Create exporters
$csvExporter = new CsvExporter("Student Results", "2026-12-28");
$markdownExporter = new MarkdownExporter("Student Results", "2026-12-28");

// Display CSV report
echo "CSV REPORT:\n";
echo $csvExporter->export($rows) . "\n\n";

// Display Markdown report
echo "MARKDOWN REPORT:\n";
echo $markdownExporter->export($rows) . "\n\n";

// Save both reports
echo "SAVING REPORTS:\n";

$csvPath = saveReport($csvExporter, $rows, "student-results");
echo "CSV saved to: " . $csvPath . "\n";

$markdownPath = saveReport($markdownExporter, $rows, "student-results");
echo "Markdown saved to: " . $markdownPath . "\n\n";

// Test file extensions
echo "File Extensions:\n";
echo "CSV: " . $csvExporter->getFileExtension() . "\n";
echo "Markdown: " . $markdownExporter->getFileExtension() . "\n\n";

// Test that the abstract class cannot be instantiated
echo "Abstract Class Test:\n";

try {
    $report = new ReportExporter("Test Report", "2026-12-28");
} catch (Error $e) {
    echo "Rejected: ReportExporter is abstract and cannot be instantiated.\n";
}

echo "\nQuestion 4 testing completed.\n";
