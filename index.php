<?php
session_start();
include 'db_connect.php';


$sql = "SELECT DISTINCT Neighbourhood FROM Bird ";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql_tree = "SELECT DISTINCT  FROM Bird ";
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
<div class="form-container">  
  <form>
  <label for="query-type"> What would you like to do? <span style="color: red;">*</span></label>
  <select id="form-selector">
    <option value="" selected disabled>I would like to ....</option>
    <option value="View-birds">View Stats about Birds in Portland</option>
    <option value="View-Trees">View Stats about Trees in Portland</option>
    <option value="Update">Update a Bird Observation</option>
  </select>
  </form>

  <div id="my-forms">
    <!-- Bird Form -->
    <form id="form-View-birds" action="tree/query.php" method="POST" style="display:none;">
      <h4>View the number of Birds in Portland!</h4>
         <div class="form-group location-selection-group">
    <label>Select the location <span style="color: red;">*</span></label>
      <input
        type="text"
        name="location"
        class="search-input"
        placeholder = "Example: Lewis..."
        autocomplete= "off"
        onkeyup="liveSearch(this.value, this.nextElementSibling)"> 
      <span class="location-results"></span>
  </div>

  <div class="form-group">
          <label for="date-from">Date From <span style="color: red;">*</span></label>
          <input type="date" id="date-from" name="date_from" required
            min="2000-01-01">
        </div>

        <div class="form-group">
          <label for="date-to">Date To <span style="color: red;">*</span></label>
          <input type="date" id="date-to" name="date_to" required
            min="2000-01-01">
        </div>
      <input type="submit" value="Search" class="submit-btn">
    </form>
    <!-- Tree Form -->

        <form id="form-View-Trees" action="tree/query.php" method="POST" style="display:none;">
      <h4>View the number of Trees in Portland!</h4>
         <div class="form-group location-selection-group">
    <label>Select the location <span style="color: red;">*</span></label>
      <input
        type="text"
        name="location"
        class="search-input"
        placeholder = "Example: Lewis..."
        autocomplete= "off"
        onkeyup="liveSearch(this.value, this.nextElementSibling)"> 
      <span class="location-results"></span>
  </div>

  <div class="form-group">
          <label for="date-from">Date From <span style="color: red;">*</span></label>
          <input type="date" id="date-from" name="date_from" required
            min="2000-01-01">
        </div>

        <div class="form-group">
          <label for="date-to">Date To <span style="color: red;">*</span></label>
          <input type="date" id="date-to" name="date_to" required
            min="2000-01-01">
        </div>
      <input type="submit" value="Search" class="submit-btn">
    </form>
    <!-- Bird Update form -->

    <form id="form-Update" action="tree/update.php" method="POST" style="display:none;">
      <h4>Update Record</h4>
      <input type="submit" value="Update" class="submit-btn">
    </form>
  </div>
</div>

<script>
  const selector = document.getElementById('form-selector');
  const birdForm = document.getElementById('form-View-birds');
  const treeForm = document.getElementById('form-View-Trees');
  const updateForm = document.getElementById('form-Update');

  selector.addEventListener('change', () => {
  birdForm.style.display   = 'none';
  treeForm.style.display   = 'none';
  updateForm.style.display = 'none';
    if (selector.value === 'View-birds') birdForm.style.display = 'block';
    if (selector.value === 'View-Trees') treeForm.style.display = 'block';
    if (selector.value === 'Update') updateForm.style.display = 'block';
  });
</script>

    <script>
          let searchTimeout;
  function liveSearch(query, resultsContainer) {
    clearTimeout(searchTimeout);
    if (query.length < 2) {
      resultsContainer.innerHTML = "";
      return;
    }
    searchTimeout = setTimeout(() => {
      fetch('search_location.php?q=' + encodeURIComponent(query))
        .then(r => r.text())
        .then(data => { resultsContainer.innerHTML = data; })
        .catch(err => console.error("Search Error:", err));
    }, 300);
  }

  function selectLocation(event, btn, desc) {
    event.preventDefault();
    const group = btn.closest(".location-selection-group");
    const input = group.querySelector(".search-input");
    const results = group.querySelector(".location-results");

    input.value = desc;
    input.style.border = "2px solid #4CAF50";
    results.innerHTML = "";
  }
  </script>
  <script>
    const dateFrom = document.getElementById('date-from');
    const dateTo = document.getElementById('date-to');
    dateFrom.addEventListener('change',() => {
    if(dateTo.value && dateTo.value < dateFrom.value){
      dateTo.value = dateFrom.value;
    }
    dateTo.min = dateFrom.value;
    });
  </script>

</body>
</html>