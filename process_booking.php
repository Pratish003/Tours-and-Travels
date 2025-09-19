<?php
// Database connection
$host = "localhost";
$username = "root";
$password = ""; // update if needed
$dbname = "travel_booking"; // replace with your DB name

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize and validate inputs
$firstName = trim($_POST['first-name'] ?? '');
$lastName = trim($_POST['last-name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$aadhaar = trim($_POST['aadhaar'] ?? '');
$address = trim($_POST['address'] ?? '');
$checkInDate = $_POST['check-in'] ?? '';
$guests = $_POST['guests'] ?? '';
$specialRequests = trim($_POST['special-requests'] ?? '');

$airportTransfer = isset($_POST['airport-transfer']) ? 1 : 0;
$guidedTour = isset($_POST['guided-tour']) ? 1 : 0;
$travelInsurance = isset($_POST['travel-insurance']) ? 1 : 0;

// You'll need to get these from JS using hidden inputs
$packageName = $_POST['package-name'] ?? '';
$packageDuration = $_POST['package-duration'] ?? '';
$totalAmount = $_POST['total-amount'] ?? 0;

$timestamp = date("Y-m-d H:i:s");

// Validate required fields
$errors = [];
if (!$firstName || !$lastName || !$email || !$phone || !$aadhaar || !$checkInDate || !$guests) {
    $errors[] = "All required fields must be filled.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Invalid phone number.";
}
if (!preg_match("/^[0-9]{12}$/", $aadhaar)) {
    $errors[] = "Invalid Aadhaar number.";
}

if ($errors) {
    echo "Error: " . implode(", ", $errors);
    exit;
}

// Insert into DB
$stmt = $conn->prepare("INSERT INTO bookings 
    (first_name, last_name, email, phone, aadhaar, address, checkin_date, guests, special_requests, 
     package_name, package_duration, airport_transfer, guided_tour, travel_insurance, total_amount, timestamp) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssssssiiids", 
    $firstName, $lastName, $email, $phone, $aadhaar, $address, $checkInDate, $guests, $specialRequests,
    $packageName, $packageDuration, $airportTransfer, $guidedTour, $travelInsurance, $totalAmount, $timestamp);

if ($stmt->execute()) {
    // Redirect to confirmation page with booking details as URL parameters
    $params = http_build_query([
        'firstName' => $firstName,
        'lastName' => $lastName,
        'packageName' => $packageName,
        'packageDuration' => $packageDuration,
        'checkIn' => $checkInDate,
        'guests' => $guests,
        'totalAmount' => $totalAmount
    ]);
    header("Location: booking_success.html?$params");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
