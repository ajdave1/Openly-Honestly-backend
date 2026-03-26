<?php

header("Content-Type: application/json");

require_once 'db_config.php';

if (isset($conn)) {

    $action = $_POST['action'] ?? '';

    switch ($action) {

        // ──────────────────────────────────────────
        // CREATE – Insert a new devotion
        // ──────────────────────────────────────────
        case 'create':
            $devotion_date       = $_POST['devotion_date']       ?? null; // timestamp
            $topic      = $_POST['topic']      ?? null; // varchar 200
            $scripture  = $_POST['scripture']  ?? null; // varchar 200
            $reflection = $_POST['reflection'] ?? null; // text
            $prayer     = $_POST['prayer']     ?? null; // text
            $challenge  = $_POST['challenge']  ?? null; // text

            if (!$devotion_date || !$topic || !$scripture || !$reflection || !$prayer || !$challenge) {
                echo json_encode([
                    "success" => false,
                    "message" => "All fields are required: devotion_date, topic, scripture, reflection, prayer, challenge."
                ]);
                break;
            }

            $sql = "INSERT INTO devotion (devotion_date, topic, scripture, reflection, prayer, challenge)
                    VALUES (:devotion_date, :topic, :scripture, :reflection, :prayer, :challenge)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':devotion_date'       => $devotion_date,
                ':topic'      => $topic,
                ':scripture'  => $scripture,
                ':reflection' => $reflection,
                ':prayer'     => $prayer,
                ':challenge'  => $challenge
            ]);

            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    "success" => true,
                    "message" => "Devotion created successfully.",
                    "id"      => $conn->lastInsertId()
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Failed to create devotion."
                ]);
            }
            break;


        // ──────────────────────────────────────────
        // READ ALL – Select all devotions
        // ──────────────────────────────────────────
        case 'read_all':
            $sql  = "SELECT id,
                            devotion_date,
                            topic,
                            scripture,
                            reflection,
                            prayer,
                            challenge
                     FROM devotion
                     ORDER BY devotion_date DESC";

            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $devotions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                "success" => true,
                "data"    => $devotions
            ]);
            break;


        // ──────────────────────────────────────────
        // READ BY ID – Select a single devotion
        // ──────────────────────────────────────────
        case 'read':
            $devotion_date = $_POST['devotion_date'] ?? null;

            if (!$id) {
                echo json_encode([
                    "success" => false,
                    "message" => "Field required: id."
                ]);
                break;
            }

            $sql  = "SELECT id,
                            devotion_date,
                            topic,
                            scripture,
                            reflection,
                            prayer,
                            challenge
                     FROM devotion
                     WHERE devotion_date = :devotion_date
                     LIMIT 1";

            $stmt = $conn->prepare($sql);
            $stmt->execute([':devotion_date' => $devotion_date]);

            $devotion = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($devotion) {
                echo json_encode([
                    "success" => true,
                    "data"    => $devotion
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Devotion not found."
                ]);
            }
            break;


        // ──────────────────────────────────────────
        // UPDATE – Update a devotion by its unique auto-incremental ID
        // ──────────────────────────────────────────
        case 'update':
            $id         = $_POST['id']         ?? null;
            $devotion_date       = $_POST['devotion_date']       ?? null;
            $topic      = $_POST['topic']      ?? null;
            $scripture  = $_POST['scripture']  ?? null;
            $reflection = $_POST['reflection'] ?? null;
            $prayer     = $_POST['prayer']     ?? null;
            $challenge  = $_POST['challenge']  ?? null;

            if (!$id) {
                echo json_encode([
                    "success" => false,
                    "message" => "Field required: id."
                ]);
                break;
            }

            // Build dynamic SET clause – only update supplied fields
            $fields = [];
            $params = [':id' => $id];

            if ($devotion_date !== null) {
                $fields[]        = "devotion_date = :devotion_date";
                $params[':devotion_date'] = $devotion_date;
            }
            if ($topic !== null) {
                $fields[]         = "topic = :topic";
                $params[':topic'] = $topic;
            }
            if ($scripture !== null) {
                $fields[]              = "scripture = :scripture";
                $params[':scripture']  = $scripture;
            }
            if ($reflection !== null) {
                $fields[]              = "reflection = :reflection";
                $params[':reflection'] = $reflection;
            }
            if ($prayer !== null) {
                $fields[]           = "prayer = :prayer";
                $params[':prayer']  = $prayer;
            }
            if ($challenge !== null) {
                $fields[]              = "challenge = :challenge";
                $params[':challenge']  = $challenge;
            }

            if (empty($fields)) {
                echo json_encode([
                    "success" => false,
                    "message" => "No fields provided to update."
                ]);
                break;
            }

            $sql  = "UPDATE devotion SET " . implode(", ", $fields) . " WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);

            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    "success" => true,
                    "message" => "Devotion updated successfully."
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "No changes made. Check the id or submitted values."
                ]);
            }
            break;


        // ──────────────────────────────────────────
        // DELETE – Delete a devotion by ID
        // ──────────────────────────────────────────
        case 'delete':
            $id = $_POST['id'] ?? null;

            if (!$id) {
                echo json_encode([
                    "success" => false,
                    "message" => "Field required: id."
                ]);
                break;
            }

            $sql  = "DELETE FROM devotion WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    "success" => true,
                    "message" => "Devotion deleted successfully."
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Devotion not found."
                ]);
            }
            break;


        // ──────────────────────────────────────────
        // If am Unknown action
        // ──────────────────────────────────────────



        
        case 'addweek':
            $data = json_decode(file_get_contents("php://input"), true);
            $mode = $_POST["mode"]      ?? null;
            $week_date = $_POST["week_date"]      ?? null;
            $week_number = $_POST["week_number"]      ?? null;
            $topic = $_POST["topic"]      ?? null;
            $themeVerse = $_POST["themeVerse"]      ?? null;
            $thought = $_POST["thought"]      ?? null;

        
            if (!$mode || !$topic || !$week_number || !$week_date || !$themeVerse || !$thought) {
                echo json_encode([
                    "success" => false,
                    "message" => "All fields are required: mode,week_date,week_number ,thought , topic, themeVerse"
                ]);
                break;
            };

             $sql = "INSERT INTO theme (mode,week_date,week_number ,thought , topic, themeVerse)
                values(:mode, :week_date, :week_number, :thought, :topic, :themeVerse);";
                
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':week_date'       => $week_date,
                ':topic'      => $topic,
                ':thought'  => $thought,
                ':themeVerse' => $themeVerse,
                ':week_number'     => $week_number,
                ':mode'  => $mode
            ]);

            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    "success" => true,
                    "message" => "Week created successfully.",
                    "id"      => $conn->lastInsertId()
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Failed to create week."
                ]);
            }
            break;


         case 'read_week':
                 $sql  = "SELECT mode,
                                week_date,
                                week_number ,
                                thought , 
                                topic, 
                                themeVerse 
                     FROM theme
                     ORDER BY week_number ASC";

            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $weeks = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                "success" => true,
                "data"    => $weeks
            ]);
            break;







        default:
            echo json_encode([
                "success" => false,
                "message" => "Invalid action. Valid actions: create, read_all, read, update, delete."
            ]);
            break;





    }



} else {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);
}
