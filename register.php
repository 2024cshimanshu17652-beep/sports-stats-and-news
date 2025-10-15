<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];

    // Format the data to be saved
    $data = "Username: $username, Mobile: $mobile, Email: $email\n";

    // Save to file (append to keep all submissions)
    file_put_contents("registrations.txt", $data, FILE_APPEND);

    // Show success message
    echo "✅ Registered Successfully!";
} else {
    echo "❌ Invalid request.";
}
?>
