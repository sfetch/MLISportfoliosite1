<?php
$pageTitle = "My Favorite Recipe";
require __DIR__ . '/header.php';
?>

<main>

  <h1>Easy No-Bake Scotcheroos Recipe</h1>

  <div style="text-align: center;">
    <img src="scotcheroos_recipe.jpg" 
         alt="Recipe card titled 'Chocolate Butterscotch Scotcheroos'. Ingredients: 1 cup sugar, 1 cup corn syrup, 1 cup peanut butter, 6 cups Rice Krispies cereal, 1 cup chocolate chips, 1 cup butterscotch chips."
         width="500">
  </div>

  <h2>Ingredients</h2>
  <ul>
    <li>1 cup sugar</li>
    <li>1 cup corn syrup</li>
    <li>1 cup peanut butter</li>
    <li>6 cups Rice Krispies cereal</li>
    <li>1 cup chocolate chips</li>
    <li>1 cup butterscotch chips</li>
  </ul>

  <div style="text-align: center;">
    <img src="scotcheroos_process.jpg" alt="mixing ingredients" width="500">
  </div>

  <h3>Instructions</h3>
  <ol>
    <li>Combine sugar and syrup.</li>
    <li>Cook until mixture boils and sugar is completely dissolved.</li>
    <li>Remove from heat and stir in peanut butter.</li>
    <li>Add Rice Krispies and stir until well blended.</li>
    <li>Press mixture into buttered pan.</li>
    <li>Melt chocolate and butterscotch chips together and frost the top.</li>
    <li>Cool and cut into squares to serve.</li>
  </ol>

  <div style="text-align: center;">
    <img src="scotcheroos_finished.jpg" alt="Scotcheroos cut into squares" width="500">
  </div>

  <!-- FIXED SECTION -->
  <h2 style="text-align: center;">Top 5 Favorite Treats</h2>

  <div style="text-align: center;">
    <table border="1" style="margin: 0 auto;">
      <tr>
        <th>Name</th>
        <th>Type</th>
        <th>Rating</th>
      </tr>
      <tr>
        <td>Scotcheroos</td>
        <td>No-bake bar</td>
        <td>⭐⭐⭐⭐⭐</td>
      </tr>
      <tr>
        <td>Chocolate Chip Cookies</td>
        <td>Baked cookie</td>
        <td>⭐⭐⭐⭐</td>
      </tr>
      <tr>
        <td>Peanut Butter Fudge</td>
        <td>Fudge</td>
        <td>⭐⭐⭐⭐</td>
      </tr>
      <tr>
        <td>Brownies</td>
        <td>Baked bar</td>
        <td>⭐⭐⭐⭐⭐</td>
      </tr>
      <tr>
        <td>Cheesecake Bites</td>
        <td>No-bake dessert</td>
        <td>⭐⭐⭐⭐</td>
      </tr>
    </table>
  </div>

  <p>
    Here’s a similar recipe:
    <a href="https://www.allrecipes.com/recipe/15585/scotcharoos/" target="_blank" rel="noopener noreferrer">Scotcheroos at AllRecipes</a>
  </p>

  <hr>

  <!-- Recipe Estimator -->
  <div class="recipe-estimator">
    <h2>Recipe Time & Cost Estimator</h2>
    <form onsubmit="return false;">
      <label for="recipe">Recipe Name:</label><br>
      <input type="text" id="recipe" name="recipe" required><br><br>

      <label for="servings">Number of Servings:</label><br>
      <input type="number" id="servings" name="servings" min="1" value="1" onchange="calculateTotals()"><br><br>

      <label for="time">Time per Serving (min):</label><br>
      <input type="number" id="time" name="time" min="1" value="10" onchange="calculateTotals()"><br><br>

      <label for="cost">Cost per Serving ($):</label><br>
      <input type="number" id="cost" name="cost" min="0" step="0.01" value="2.50" onchange="calculateTotals()"><br><br>

      <label for="totalTime">Estimated Total Time (min):</label><br>
      <input type="text" id="totalTime" name="totalTime" readonly><br><br>

      <label for="totalCost">Estimated Total Cost ($):</label><br>
      <input type="text" id="totalCost" name="totalCost" readonly><br><br>

      <input type="submit" value="Calculate" onclick="calculateTotals()">
    </form>
  </div>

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

</main>

<?php require __DIR__ . '/footer.php'; ?>





