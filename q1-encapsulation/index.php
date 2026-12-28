<?php
declare(strict_types=1);

// Name: Owusu-Afari Lois Afaribea
// Student ID: 22457456
// Question 1: Encapsulation Testing

require_once "StudentRecord.php";


$record = new StudentRecord("22457456", "Lois Afaribea");

echo "STUDENT ACADEMIC RECORD\n";
echo "-----------------------\n";

echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n\n";


echo "Adding Scores:\n";

echo "DCIT 201: ";
var_export($record->addScore("DCIT 201", 85.0));
echo "\n";

echo "DCIT 202: ";
var_export($record->addScore("DCIT 202", 78.0));
echo "\n";

echo "MATH 101: ";
var_export($record->addScore("MATH 101", 65.0));
echo "\n\n";


echo "Testing Invalid Scores:\n";

echo "Score above 100: ";
var_export($record->addScore("DCIT 203", 110.0));
echo "\n";

echo "Duplicate course: ";
var_export($record->addScore("DCIT 201", 90.0));
echo "\n";

echo "Bad course code: ";
var_export($record->addScore("dcit201", 70.0));
echo "\n\n";

echo "Average Score: " . $record->getAverage() . "\n";
echo "Number of Courses: " . $record->getCourseCount() . "\n\n";


echo "Course Grades:\n";
echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $record->getGrade("DCIT 202") . "\n";
echo "MATH 101: " . $record->getGrade("MATH 101") . "\n";
echo "DCIT 999: " . $record->getGrade("DCIT 999") . "\n\n";


echo "Testing Empty Name:\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}


echo "\nTesting Private Scores:\n";

try {
    var_dump($record->scores);
} catch (Error $e) {
    echo "Rejected: Scores cannot be accessed from outside the class.\n";
}


echo "\nTesting Readonly Student ID:\n";

try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Rejected: Student ID cannot be changed.\n";
}

echo "\nQuestion 1 testing completed.\n";
