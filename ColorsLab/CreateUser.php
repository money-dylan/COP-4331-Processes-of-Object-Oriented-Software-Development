<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header("Content-Type: application/json; charset=utf-8");

$inData = json_decode(file_get_contents("php://input"), true);

$firstName = $inData["firstName"] ?? "";
$lastName  = $inData["lastName"] ?? "";
$login     = $inData["login"] ?? "";
$password  = $inData["password"] ?? "";

$conn = new mysqli("localhost", "COP4331User", "COP4331Password", "COP4331");
if ($conn->connect_error) {
    returnWithError("Database connection failed: " . $conn->connect_error);
    exit;
}

// Check for duplicate login
$stmt = $conn->prepare("SELECT ID FROM Users WHERE Login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $conn->close();
    returnWithError("Username already exists.");
    exit;
}
$stmt->close();

// Hash password and insert
$hashedPassword = md5($password);
$stmt = $conn->prepare("INSERT INTO Users (FirstName, LastName, Login, Password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $firstName, $lastName, $login, $hashedPassword);

if ($stmt->execute()) {
    returnWithSuccess("User created successfully.");
} else {
    returnWithError("Insert failed: " . $stmt->error);
}

$stmt->close();
$conn->close();

function returnWithError($err) {
    echo json_encode(["error" => $err]);
}

function returnWithSuccess($msg) {
    echo json_encode(["error" => "", "message" => $msg]);
}
?>