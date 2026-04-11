<?php
include 'db_connect.php';

if (isset($_POST['submitBirdView'])) {
    
    $location= $_POST['location'];
    $date_from = $_POST['date_from'];
    $date_to = $_POST['date_to'];

    $query_BView = $_POST['submitBirdView'];

      $stmt = $pdo->prepare("SELECT SpeciesCommon
                              FROM BirdSpecies
                              JOIN Bird ON Bird.BirdSpeciesID = BirdSpecies.ID 
                              WHERE Bird.Neighbourhood = '$location' AND Bird.ObservedDate BETWEEN $date_from and $date_to");
      $stmt->execute([$query_BView]);
      
      $res = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_POST['submitTreeView'])) {
    try{
    
    $TSpecies= $_POST['tree-species'];
    $size = $_POST['size'];

    $query_TView = $_POST['submitTreeView'];

      $stmt = $pdo->prepare("SELECT ID 
                              FROM Tree
                              WHERE Tree.Speices = '$TSpecies' AND Tree.MatureSize = '$size' ");
      $stmt->execute([$query_TView]);
      
      $res = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    catch (Exception $e) {
      echo 'Failed to redirect: ' . $e->getMessage();
   }
      }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portland Bird-Tree Database</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="index.css">
</head>
<body class="bod">
        <div id="" class="card tab-content active-tab">
        <h2>Top 5 Stricken Morals</h2>
        <ol>
            <?php foreach ($res as $row): ?>
                <li>
                    <span class="queryview"><?php echo htmlspecialchars($res); ?></span> 
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</body>
</html>