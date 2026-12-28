# DCIT201 Assignment 2 - PHP

Name: Owusu-Afari Lois Afaribea

Student ID: 22457456

Programme: BSc. Information Technology

GitHub Repository: https://github.com/Owusu-AfariLoisAfaribea/dcit201-assignment2-php-22457456

## Introduction

This project contains my answers to the four questions in Assignment 2. I used PHP to practise the different Object-Oriented Programming concepts.

The four questions are about:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question has its own folder and an index.php file for testing the program.

## How to Run the Programs

I used PHP through PowerShell to run the programs. The commands below can be run from the main project folder.

Question 1: C:\php\php.exe .\q1-encapsulation\index.php

Question 2: C:\php\php.exe .\q2-inheritance\index.php

Question 3: C:\php\php.exe .\q3-polymorphism\index.php

Question 4: C:\php\php.exe .\q4-abstraction\index.php

## Question 1 - Encapsulation

For this question, I created a StudentRecord class.

I used private properties to protect the student's name and scores. I also made the student ID public readonly so it can be viewed but cannot be changed after it has been set.

The class checks the student ID, name, course codes and scores. It can also calculate the average score and give the grade for each course.

Difference between private and readonly:

Private means that a property can only be accessed inside its class. Readonly means that a property cannot be changed after it has been initialized.

Test Output:

STUDENT ACADEMIC RECORD
-----------------------
Student ID: 22457456
Student Name: Lois Afaribea

Adding Scores:
DCIT 201: true
DCIT 202: true
MATH 101: true

Testing Invalid Scores:
Score above 100: false
Duplicate course: false
Bad course code: false

Average Score: 76
Number of Courses: 3

Course Grades:
DCIT 201: A
DCIT 202: B+
MATH 101: C+
DCIT 999: N/A

Testing Empty Name:
Rejected: Name cannot be empty.

Testing Private Scores:
Rejected: Scores cannot be accessed from outside the class.

Testing Readonly Student ID:
Rejected: Student ID cannot be changed.

Question 1 testing completed.

## Question 2 - Inheritance

For this question, I created a parent class called Product. The other classes inherit from it.

The classes are FoodItem, ElectronicItem and SmartPhone.

FoodItem handles expiry dates, while ElectronicItem handles warranty months. SmartPhone inherits from ElectronicItem and adds storage capacity.

Protected and private properties:

The name property is protected, so child classes can access it. The SKU property is private, so it can only be accessed directly inside the Product class. The child classes use the getSku() method to get the SKU.

Final method:

I used the final keyword on getSku(). This prevents a child class from overriding the method.

If I try to override it in a child class, PHP gives an error similar to:

Cannot override final method Product::getSku()

Test Output:

PRODUCT INHERITANCE TEST
------------------------

Food Items:
Product: Milk, Price: GHS 25, SKU: FOOD001, Expiry Date: 2026-12-20
Product: Bread, Price: GHS 15, SKU: FOOD002, Expiry Date: 2027-01-15

Electronic Item:
Product: Laptop, Price: GHS 5000, SKU: ELEC001, Warranty: 24 months

Smartphone:
Product: Samsung Phone, Price: GHS 3500, SKU: PHONE001, Warranty: 12 months, Storage: 256GB

Expiry Tests:
Milk expired: true
Bread expired: false

Smartphone Discount:
Original Price: GHS 3500
Price after 10% discount: GHS 3150

SKU: PHONE001
Phone is a Product: true
Phone parent class: ElectronicItem

Invalid Discount Test:
Rejected: Invalid discount percentage.

Question 2 testing completed.

## Question 3 - Polymorphism

For this question, I created a PaymentMethod interface and four classes that implement it.

The classes are MobileMoney, CardPayment, CashPayment and BankTransfer.

Each payment method calculates its own fee. I used one checkout() function to handle all the payment types.

This is polymorphism because the same function works with different payment methods.

Another payment method, such as GiftVoucher, can be added by creating a new class that implements the PaymentMethod interface. The checkout() function will not need to be changed.

Test Output:

PAYMENT POLYMORPHISM TEST
-------------------------

Checkout Results:
MTN Mobile Money | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending in 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
GCB Bank Transfer | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

Invalid Mobile Money Test:
Rejected: Phone number must be exactly 10 digits and start with 0.

Question 3 testing completed.

## Question 4 - Abstraction

For this question, I created an interface called Exportable, a trait called Timestampable and an abstract class called ReportExporter.

I also created CsvExporter and MarkdownExporter to export reports in different formats.

The saveReport() function saves the reports inside the output folder.

Final and abstract methods:

The export() method is final, so child classes cannot change the main export process.

The formatHeader() and formatRow() methods are abstract. This means that the child classes must provide their own code for formatting the reports.

Difference between interface, abstract class and trait:

An interface contains methods that a class must implement.

An abstract class can have normal methods and abstract methods that child classes must complete.

A trait allows methods to be reused in different classes.

Test Output:

REPORT ABSTRACTION TEST
-----------------------

CSV REPORT:
Name,Course,Score
Ama,DCIT 201,85
Kojo,DCIT 202,78
Abena,MATH 101,65
Total Records: 3
Generated on 2026-12-28

MARKDOWN REPORT:
# Student Results

| Name | Course | Score |
| --- | --- | --- |
| Ama | DCIT 201 | 85 |
| Kojo | DCIT 202 | 78 |
| Abena | MATH 101 | 65 |
Total Records: 3
Generated on 2026-12-28

SAVING REPORTS:
CSV saved to: q4-abstraction/output/student-results.csv
Markdown saved to: q4-abstraction/output/student-results.md

File Extensions:
CSV: csv
Markdown: md

Abstract Class Test:
Rejected: ReportExporter is abstract and cannot be instantiated.

Question 4 testing completed.

## AI Use

I used ChatGPT to help me understand some parts of the assignment, work on the PHP code and correct errors I encountered. I also ran the programs to check that they were working.
