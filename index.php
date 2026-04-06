<?php
session_start();
include 'db_connect.php';


$sql = "SELECT DISTINCT Neighbourhood FROM Bird LIMIT 10";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
  <h1><b>Welcome to Portland Bird-Tree Database!</b></h1>
  <div class="container">
  <div class="card">
    Search & Update the Portland-Tree Database!<br><br>
          <label for="query-type"> What would you like to do? <span style="color: red;">*</span></label>
<div class="form-container">  
  <form>
  <select id="form-selector">
    <option value="" selected disabled>pick one !</option>
    <option value="Find">Find</option>
    <option value="Update">Update</option>
  </select>
  </form>

  <div id="my-forms">
    <form id="form-Find" action="tree/query.php" method="POST" style="display:none;">
      <h4>Pick your location</h4>
      <?php foreach ($results as $row): ?>
        <div class="Location">
          <span><?php echo htmlspecialchars($row['Neighbourhood']); ?></span>
          <input type="checkbox" name="commandments[]" value="<?php echo htmlspecialchars($row['Neighbourhood']); ?>">
        </div>
      <?php endforeach; ?>
      <input type="submit" value="Search" class="submit-btn">
    </form>
    <form id="form-Update" action="tree/update.php" method="POST" style="display:none;">
      <h4>Update Record</h4>
      <input type="submit" value="Update" class="submit-btn">
    </form>
  </div>
</div>

<script>
  const selector = document.getElementById('form-selector');
  const findForm = document.getElementById('form-Find');
  const updateForm = document.getElementById('form-Update');

  selector.addEventListener('change', () => {
    // Hide all first
    findForm.style.display = 'none';
    updateForm.style.display = 'none';

    // Show the selected one
    if (selector.value === 'Find') findForm.style.display = 'block';
    if (selector.value === 'Update') updateForm.style.display = 'block';
  });
</script>

</body>
</html>