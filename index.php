<?php

require_once __DIR__ . '/StudentRecord.php';
require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/Payment.php';
require_once __DIR__ . '/ReportExporter.php';

$record = new StudentRecord('12345678', 'Ama Mensah');

echo "Student: {$record->getName()} ({$record->studentId})\n\n";

echo "Adding scores:\n";
foreach ([
    ['DCIT 201', 82.0],
    ['DCIT 202', 76.0],
    ['DCIT 203', 68.0],
] as [$courseCode, $score]) {
    echo "$courseCode: " . ($record->addScore($courseCode, $score) ? 'added' : 'rejected') . "\n";
}

echo "\nInvalid entries:\n";
echo 'Score above 100: ' . ($record->addScore('DCIT 204', 105.0) ? 'added' : 'rejected') . "\n";
echo 'Duplicate course: ' . ($record->addScore('DCIT 201', 90.0) ? 'added' : 'rejected') . "\n";
echo 'Bad course code: ' . ($record->addScore('dcit 205', 70.0) ? 'added' : 'rejected') . "\n";

echo "\nCourse count: {$record->getCourseCount()}\n";
echo 'Average: ' . number_format($record->getAverage(), 2) . "\n";
echo "Grades:\n";
foreach (['DCIT 201', 'DCIT 202', 'DCIT 203', 'DCIT 204'] as $courseCode) {
    echo "$courseCode: {$record->getGrade($courseCode)}\n";
}

echo "\nEncapsulation checks:\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $exception) {
    echo "Empty name rejected: {$exception->getMessage()}\n";
}

try {
    echo $record->scores;
} catch (Error $error) {
    echo "Scores cannot be accessed from outside: {$error->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $error) {
    echo "Student ID cannot be changed: {$error->getMessage()}\n";
}

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-12-01');
$freshFood = new FoodItem('Canned Beans', 18.50, 'FD-002', '2027-06-30');
$electronics = new ElectronicItem('Bluetooth Speaker', 450.00, 'EL-001', 12);
$phone = new SmartPhone('Campus Phone', 3200.00, 'EL-002', 24, 256);

echo "\nProduct summaries:\n";
foreach ([$expiredFood, $freshFood, $electronics, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date('Y-m-d');
echo "\nExpired food checks (today: $today):\n";
echo 'Jasmine Rice 5kg: ' . ($expiredFood->isExpired($today) ? 'expired' : 'not expired') . "\n";
echo 'Canned Beans: ' . ($freshFood->isExpired($today) ? 'expired' : 'not expired') . "\n";

$phone->applyDiscount(10);
echo "\nPhone after 10% discount:\n";
echo $phone->getSummary() . "\n";

echo "\nInheritance checks:\n";
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'SmartPhone direct parent: ' . get_parent_class($phone) . "\n";

$paymentMethods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('Ghana Commercial Bank'),
];
$checkoutAmount = 200.00;
$totalFees = 0.0;

echo "\nCheckout options:\n";
foreach ($paymentMethods as $paymentMethod) {
    echo checkout($paymentMethod, $checkoutAmount) . "\n";
    $totalFees += $paymentMethod->getFee($checkoutAmount);
}
echo 'Total fees: GHS ' . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $exception) {
    echo "Invalid mobile money number rejected: {$exception->getMessage()}\n";
}

$scoreRows = [
    ['Student ID' => '12345678', 'Name' => 'Ama Mensah', 'Score' => 82],
    ['Student ID' => '23456789', 'Name' => 'Kojo Asare', 'Score' => 76],
    ['Student ID' => '34567890', 'Name' => 'Esi Boateng', 'Score' => 68],
];
$reportDate = date('Y-m-d');
$csvExporter = new CsvExporter('Lab Scores', $reportDate);
$markdownExporter = new MarkdownExporter('Lab Scores', $reportDate);

echo "\nCSV report:\n";
echo $csvExporter->export($scoreRows) . "\n";
echo "\nMarkdown report:\n";
echo $markdownExporter->export($scoreRows) . "\n";

echo "\nSaved reports:\n";
echo saveReport($csvExporter, $scoreRows, 'lab-scores') . "\n";
echo saveReport($markdownExporter, $scoreRows, 'lab-scores') . "\n";

try {
    new ReportExporter('Lab Scores', $reportDate);
} catch (Error $error) {
    echo "ReportExporter cannot be instantiated: {$error->getMessage()}\n";
}
