<?php

include 'db_connect.php';

$value = filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW); 

if (!empty($value)) {
    try {

        $stmt = $pdo->prepare('SELECT DISTINCT SpeciesCommon FROM BirdSpecies  WHERE SpeciesCommon LIKE ? LIMIT 15');
        $searchTerm = '%' . $value . '%'; 
        $stmt->execute([$searchTerm]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($results) {
            foreach ($results as $result) {
                $desc = htmlspecialchars($result['SpeciesCommon'], ENT_QUOTES, 'UTF-8');
                echo "<button type='button' class='search-result-item' 
                        onclick=\"selectBirdSpecies(event, this, '{$desc}')\">
                        {$desc}
                    </button>";
            }
        } else {
            echo "<button type='button' class='search-result-item' onclick=\"selectBirdSpecies(event, this, '{$value}')\">
                        {$value}
                    </button>";
        }

    } catch (PDOException $e) {
        error_log('Database error in search_bird_species.php: ' . $e->getMessage()); 
        echo 'Search unavailable.';
    }
}
?>