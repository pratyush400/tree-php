<!-- authors: Daniel and Pratyush -->
<?php
session_start();
include 'db_connect.php';


$sql = "SELECT DISTINCT Neighbourhood FROM Bird ";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql_tree = "SELECT DISTINCT Species FROM Tree ";
$stmt_tree = $pdo->prepare($sql_tree);
$stmt_tree->execute();
$results_tree = $stmt_tree->fetchAll(PDO::FETCH_ASSOC);

$sql_bird = "SELECT DISTINCT SpeciesCommon FROM BirdSpecies ";
$stmt_bird = $pdo->prepare($sql_bird);
$stmt_bird->execute();
$results_bird = $stmt_bird->fetchAll(PDO::FETCH_ASSOC);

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
    <form id="form-View-birds" action="query.php" method="POST" style="display:none;">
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
      <input type="submit" name ="submitBirdView" value = "Search" class="submit-btn">
    </form>
    <!-- Tree Form -->

        <form id="form-View-Trees" action="query.php" method="POST" style="display:none;">
      <h4>View the number of Trees in Portland!</h4>
         <div class="form-group tree-selection-group">
    <label>Select the Tree Species <span style="color: red;">*</span></label>
      <input
        type="text"
        name="tree_species"
        class="tree-search-input"
        placeholder = "Example: Prunus..."
        autocomplete= "off"
        onkeyup="liveSearch_tspecies(this.value, this.nextElementSibling)"> 
      <span class="tree-results"></span>
  </div>

  <div class="form-group">

          <label for="size">Tree Size<span style="color: red;">*</span></label>
          <select name="size" id="size">
                <option value="" selected disabled>Select Size ....</option>
    <option value="Small">Small</option>
    <option value="Medium">Medium</option>
    <option value="Large">Large</option></select>
        </div>

      <input type="submit" name ="submitTreeView" value = "Search" class="submit-btn">
    </form>
    <!-- Bird Update form -->

    <form id="form-Update" action="query.php" method="POST" style="display:none;">
      <h4>Update Bird Observation Record!</h4>
         <div class="form-group location-selection-group">
       <label>Select the location of your observation  <span style="color: red;">*</span></label>
      <input
        type="text"
        name="location"
        class="search-input"
        placeholder = "Example: Lewis..."
        autocomplete= "off"
        onkeyup="liveSearch(this.value, this.nextElementSibling)"> 
      <span class="location-results"></span>
</div>
      <div class="form-group bird-selection-group">
    <label>Select the Bird Species You Observed <span style="color: red;">*</span></label>
      <input
        type="text"
        name="bird-species"
        class="bird-search-input"
        placeholder = "Example: Prairie..."
        autocomplete= "off"
        onkeyup="liveSearch_bspecies(this.value, this.nextElementSibling)"> 
      <span class="bird-results"></span>
  </div>

        <div class="form-group">
          <label for="date-update">Date of Observation <span style="color: red;">*</span></label>
          <input type="date" id="date-update" name="date_update" required
            min="2000-01-01">
        </div>

      <input type="submit" name ="Update" value = "Update" class="submit-btn">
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

    function liveSearch_tspecies(query, resultsContainer) {
    clearTimeout(searchTimeout);
    if (query.length < 2) {
      resultsContainer.innerHTML = "";
      return;
    }
    searchTimeout = setTimeout(() => {
      fetch('search_tree_species.php?q=' + encodeURIComponent(query))
        .then(r => r.text())
        .then(data => { resultsContainer.innerHTML = data; })
        .catch(err => console.error("Search Error:", err));
    }, 300);
  }

      function liveSearch_bspecies(query, resultsContainer) {
    clearTimeout(searchTimeout);
    if (query.length < 2) {
      resultsContainer.innerHTML = "";
      return;
    }
    searchTimeout = setTimeout(() => {
      fetch('search_bird_species.php?q=' + encodeURIComponent(query))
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

  function selectTreeSpecies(event, btn, desc) {
    event.preventDefault();
    const group = btn.closest(".tree-selection-group");
    const input = group.querySelector(".tree-search-input");
    const results = group.querySelector(".tree-results");

    input.value = desc;
    input.style.border = "2px solid #4CAF50";
    results.innerHTML = "";
  }

    function selectBirdSpecies(event, btn, desc) {
    event.preventDefault();
    const group = btn.closest(".bird-selection-group");
    const input = group.querySelector(".bird-search-input");
    const results = group.querySelector(".bird-results");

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