<?php
declare(strict_types=1);

// Name: Owusu-Afari Lois Afaribea
// Student ID: 22457456
// Question 2: Inheritance Testing

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "PRODUCT INHERITANCE TEST\n";
echo "------------------------\n\n";

// Create food items
$food1 = new FoodItem("Milk", 25.00, "FOOD001", "2026-12-20");
$food2 = new FoodItem("Bread", 15.00, "FOOD002", "2027-01-15");

// Create electronic items
$electronic = new ElectronicItem("Laptop", 5000.00, "ELEC001", 24);

// Create smartphone
$phone = new SmartPhone("Samsung Phone", 3500.00, "PHONE001", 12, 256);

// Display summaries
echo "Food Items:\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n\n";

echo "Electronic Item:\n";
echo $electronic->getSummary() . "\n\n";

echo "Smartphone:\n";
echo $phone->getSummary() . "\n\n";

// Test expiry dates
echo "Expiry Tests:\n";
echo "Milk expired: ";
var_export($food1->isExpired("2026-12-28"));
echo "\n";

echo "Bread expired: ";
var_export($food2->isExpired("2026-12-28"));
echo "\n\n";

// Test discount
echo "Smartphone Discount:\n";
echo "Original Price: GHS " . $phone->getPrice() . "\n";
echo "Price after 10% discount: GHS " . $phone->applyDiscount(10) . "\n\n";

// Test inherited methods
echo "SKU: " . $phone->getSku() . "\n";
echo "Phone is a Product: ";
var_export($phone instanceof Product);
echo "\n";

echo "Phone parent class: " . get_parent_class($phone) . "\n\n";

// Test invalid discount
echo "Invalid Discount Test:\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

echo "\nQuestion 2 testing completed.\n";
