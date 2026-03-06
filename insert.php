<?php

 require_once "db_config.php";

if (!isset($conn)) {
    die("Database connection not found.");
}

try {
    $thought = "Obedience is the catalyst for transformation. Aligning our thoughts and actions with God reshapes our identity and deepens our intimacy with Him.";
    $themeVerse = "…be transformed by the renewing of your mind. Then you will be able to test and approve what God’s will is…";

    $sql = "INSERT INTO theme (mode,week_date,week_number ,thought , topic, themeVerse)
    values(:mode, :date, :week, :thought, :topic, :themeVerse);
    ";
  
$stmt = $conn->prepare($sql);

    $stmt->execute([
        ':mode'       => 'weekly',
        ':week'       => 9,
        ':date'       => null,
        ':thought'    => $thought,
        ':topic'      => "Transformative Obedience",
        ':themeVerse' => $themeVerse
    ]);


    echo "✅ data inserted successfully";

} catch (PDOException $e) {
    echo "❌ Table creation failed: " . $e->getMessage();
}
?>
                                                            