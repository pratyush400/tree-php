<?php
session_start();
include 'db_connect.php';
$res = [];
if (isset($_POST['submitBirdView'])) {
    $queryName = 'Here are your Bird Observation Results from ';
    $location= $_POST['location'];
    $date_from = $_POST['date_from'];
    $date_to = $_POST['date_to'];
    $queryAttribute1 = $_POST['date_from'];
    $queryAttribute2 = $_POST['date_to'];
        $queryFiller = ' to ';
        $queryFiller2 = ' in ';
        $insertCount = '';




    $query_BView = $_POST['submitBirdView'];
    $var = 'SpeciesCommon';
    $var2 = '';
    $var3 = '';

      $stmt = $pdo->prepare("SELECT SpeciesCommon
                              FROM BirdSpecies
                              JOIN Bird ON Bird.BirdSpeciesID = BirdSpecies.ID 
                              WHERE Bird.Neighbourhood = '$location' AND Bird.ObservedDate BETWEEN '$date_from' and '$date_to'");
      $stmt->execute();
      
      $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if (isset($_POST['submitTreeView'])) {
    $queryName = 'Here are your Tree Observation Results of the species: ';
    $queryAttribute1 = $_POST['tree-species'];
    $queryAttribute2 = $_POST['size'];
    $queryFiller = 'and of Size: ';
    $queryFiller2 = '';
    $location = '';
    $var = 'Total';
    $var2 = 'XCoordinate';
    $var3 = 'YCoordinate';
    $insertCount = '';



    $TSpecies= $_POST['tree-species'];
    $size = $_POST['size'];
    $query_TView = $_POST['submitTreeView'];
    //   $stmt = $pdo->prepare("SELECT ID, XCoordinate, YCoordinate FROM Tree
    //                         WHERE Tree.Species = '$TSpecies' AND Tree.MatureSize = '$size'");
        $stmt = $pdo->prepare("INSERT COUNT(*) AS Total FROM Tree
                            WHERE Tree.Species = '$TSpecies' AND Tree.MatureSize = '$size'");
      $stmt->execute();
      
      $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


if (isset($_POST['Update'])) {
    $queryName = 'Your Observation Has been Injected! ';
    $bspecies = $_POST['bird-species'];
    $location2 = $_POST['location'];
    $date = $_POST['date-update'];
    $queryAttribute1 = "The new number of Bird Observed Rows are: ";
    $queryAttribute2 = "";
    $queryFiller = '';
    $queryFiller2 = '';
    $location = '';
    $var2 = '';
    $var3 = '';


    $query_TView = $_POST['Update'];
$sql = "INSERT INTO Bird (BirdSpeciesID, Neighbourhood, ObservedDate) 
        VALUES (
            (SELECT ID FROM BirdSpecies WHERE SpeciesCommon = :species), 
            :location, 
            :obs_date
        )";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    'species'  => $bspecies,
    'location' => $location2,
    'obs_date' => $date
]);
$var = ''; 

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
<body class="reg_bod">
      <div class="content">
                <h2> <?php echo $queryName ?>  <?php echo $queryAttribute1?> <?php echo $queryFiller?>  <?php echo $queryAttribute2?> <?php echo $queryFiller2?> <?php echo $location?> </h2>
                  <div class="container">
  <div class="card">
        <div class="content">
        <ol>
            <?php foreach ($res as $row): ?>
                <li>
                    <span class="queryview"><?php echo htmlspecialchars($row[$var]); ?>  <?php echo $insertCount; ?>  <?php echo htmlspecialchars($row[$var2]); ?>  <?php echo htmlspecialchars($row[$var3]); ?> </span> 
                </li>
            <?php endforeach; ?>

        </ol>
            </div>
            </div>
            </div>
    </div>
</body>
</html>