// Safe - user input never touches the SQL string directly
$stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute([':email' => $user_input]);
vs the dangerous way they should know to avoid:
php// Vulnerable - never do this
$result = $conn->query("SELECT * FROM users WHERE email = '$user_input'");