<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recipe Estimator</title>
<style>
  body { font-family: Arial, sans-serif; background: #fffaf3; color: #333; margin: 2em; }
  form { background: #ffffff; padding: 20px; border-radius: 8px; max-width: 500px; border: 1px solid #e2d5c2; }
  label { font-weight: bold; }
  input { width: 100%; margin-bottom: 15px; padding: 8px; border-radius: 4px; border: 1px solid #ccc; }
  input[readonly] { background-color: #f0f0f0; }
  input[type="submit"] { background: #e58933; color: white; border: none; cursor: pointer; }
  input[type="submit"]:hover { background: #cc7427; }
</style>
</head>
<body>

<h2>Recipe Time & Cost Estimator</h2>
<form>
  <label for="recipe">Recipe Name:</label><br>
  <input type="text" id="recipe" name="recipe" required><br>

  <label for="servings">Number of Servings:</label><br>
  <input type="number" id="servings" name="servings" min="1" value="1" onchange="calculateTotals()"><br>

  <label for="time">Time per Serving (min):</label><br>
  <input type="number" id="time" name="time" min="1" value="10" onchange="calculateTotals()"><br>

  <label for="cost">Cost per Serving ($):</label><br>
  <input type="number" id="cost" name="cost" min="0" step="0.01" value="2.50" onchange="calculateTotals()"><br>

  <label for="totalTime">Estimated Total Time (min):</label><br>
  <input type="text" id="totalTime" name="totalTime" readonly><br>

  <label for="totalCost">Estimated Total Cost ($):</label><br>
  <input type="text" id="totalCost" name="totalCost" readonly><br>

  <input type="submit" value="Calculate">
</form>

<script>
function calculateTotals() {
  const servings = parseFloat(document.getElementById('servings').value) || 0;
  const time = parseFloat(document.getElementById('time').value) || 0;
  const cost = parseFloat(document.getElementById('cost').value) || 0;

  const totalTime = servings * time;
  const totalCost = servings * cost;

  document.getElementById('totalTime').value = totalTime.toFixed(0);
  document.getElementById('totalCost').value = totalCost.toFixed(2);
}
</script>

</body>
</html>