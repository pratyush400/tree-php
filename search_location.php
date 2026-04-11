<?php

include 'db_connect.php';

$value = filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW); 

if (!empty($value)) {
    try {

        $stmt = $pdo->prepare('SELECT DISTINCT Neighbourhood FROM Bird WHERE Neighbourhood LIKE ? LIMIT 15');
        $searchTerm = '%' . $value . '%'; 
        $stmt->execute([$searchTerm]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($results) {
            foreach ($results as $result) {
                $desc = htmlspecialchars($result['Neighbourhood'], ENT_QUOTES, 'UTF-8');
                echo "<button type='button' class='search-result-item' 
                        onclick=\"selectLocation(event, this, '{$desc}')\">
                        {$desc}
                    </button>";
            }
        } else {
            echo "<button type='button' class='search-result-item' onclick=\"selectLocation(event, this, '{$value}')\">
                        {$value}
                    </button>";
        }

    } catch (PDOException $e) {
        // Log the error internally and show a generic message
        error_log('Database error in search_location.php: ' . $e->getMessage()); 
        echo 'Search unavailable.';
    }
}
?>