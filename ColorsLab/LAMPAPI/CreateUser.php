<?php
header("Content-Type: application/json");

$inData = json_decode(file_get_contents("php://input"), true);

$firstName = $inData["firstName"];
$lastName = $inData["lastName"];
$login = $inData["login"];
$password = $inData["password"];

$conn = new mysqli("localhost", "COP4331User", "COP4331Password", "COP4331");

if ($conn->connect_error) {
    returnWithError($conn->connect_error);
} else {
    // Check if login already exists
    $stmt = $conn->prepare("SELECT ID FROM Users WHERE Login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        returnWithError("Username already exists.");
    } else {
        $stmt->close();

        // Hash the password before storing
        $hashedPassword = md5($password); // You can upgrade to password_hash() later

        $stmt = $conn->prepare("INSERT INTO Users (FirstName, LastName, Login, Password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $firstName, $lastName, $login, $hashedPassword);

        if ($stmt->execute()) {
            returnWithError(""); // success
        } else {
            returnWithError("Insert failed.");
        }
    }

    $stmt->close();
    $conn->close();
}

function returnWithError($err)
{
    $retValue = ['error' => $err];
    echo json_encode($retValue);
}
?>