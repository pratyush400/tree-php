<?php
session_start();
include 'db_connect.php';


$sql = "SELECT Neighbourhood FROM Bird";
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
          <script>
          const formSelect = document.getElementById('form-selector'),   
          myForms    = document.getElementById('my-forms');
formSelect.oninput=()=>{ myForms.className = `f-${formSelect.value}` }
        </script>
  <div class="content">
  <h1><b>Welcome to Portland Bird-Tree Database!</b></h1>
  <div class="container">
  <div class="card">
    What would you like to know ?
    <div class="form-container">
      <form action="tree/query.php" method="post">
      <div class="form-group">
          <label for="query-type"> Search & Update the Portland-Tree Database!<span style="color: red;">*</span></label>
          <select id="form-selector">
  <option value="query" selected disabled>pick one !</option>
  <option value="Find">Find</option>
  <option value="Update">Update</option>
</select>
          <div id="my-forms">
          <form name="Find">
            <h4>Pick your location</h4>
            <form id="myForm" method="POST" class="morals-form">
  <?php foreach ($results as $row): ?>
    <div class="Location">
      <span class="location-id">
        <?php echo htmlspecialchars($row['Neighbourhood']); ?>
      </span>
      <input 
        class="moral-check"
        type="checkbox" 
        name="commandments[]" 
        id="chk_<?php echo $row['Neighbourhood']; ?>" 
        value="<?php echo $row['Neighbourhood']; ?>"
      >
    </div>
  <?php endforeach; ?>

  <input type="submit" value="Submit" class="submit-btn">
</form>
          </form>
          <form name="Update">
            <h4> form Output</h4>
          </form>
        <input type="submit" name="submit" value="submit" class="submit-btn">

      </form>
    </div>
  </div>
  </div>
  </div>
</body>
</html>