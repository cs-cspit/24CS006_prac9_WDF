<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$username = htmlspecialchars(trim($_POST['username']));
$password = htmlspecialchars(trim($_POST['password']));
$data = "Username: $username | Password: $password" . PHP_EOL;
$file = "logins.txt";
if (file_put_contents($file, $data, FILE_APPEND | LOCK_EX)) {
echo "<h2>Login Successful</h2>";
echo "<p>Welcome, $username!</p>";
} else {
echo "<h2>Error</h2>";
echo "<p>Could not save login. Try again.</p>";
}
} else {
echo "<h2>Invalid Access</h2>";
}
?>