<?php

include 'db_connect.php';

$value = filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW); 

if (!empty($value)) {
    try {

        $stmt = $pdo->prepare('SELECT DISTINCT Species FROM Tree WHERE Species LIKE ? LIMIT 15');
        $searchTerm = '%' . $value . '%'; 
        $stmt->execute([$searchTerm]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($results) {
            foreach ($results as $result) {
                $desc = htmlspecialchars($result['Species'], ENT_QUOTES, 'UTF-8');
                echo "<button type='button' class='search-result-item' 
                        onclick=\"selectTreeSpecies(event, this, '{$desc}')\">
                        {$desc}
                    </button>";
            }
        } else {
            echo "<button type='button' class='search-result-item' onclick=\"selectTreeSpecies(event, this, '{$value}')\">
                        {$value}
                    </button>";
        }

    } catch (PDOException $e) {
        error_log('Database error in search_location.php: ' . $e->getMessage()); 
        echo 'Search unavailable.';
    }
}
?>