<?php
$pageTitle = "Welcome! I'm Shannon";
require __DIR__ . '/header.php';
?>

<main>
  <h2>Welcome</h2>
<img src="me.jpg" alt="A picture of me" width="300">
  <p>
    My name is Shannon Fetch. I live in Wyoming and I'm the stereotypical cat lady librarian.
    In my free time, I enjoy reading, singing, and anything in the water.
  </p>
  <div style="display:flex; gap: 10px;">
    <div style="width: 50%; text-align:center;">
      <img src="cats.jpg" alt="my cats" style="width: 100%; height: auto;">
      <p style="margin-top: 8px;">My cats, Jasper and Furley</p>
    </div>
    <div style="width: 50%; text-align:center;">
      <img src="puzzle.jpg" alt="puzzle by Eric Dowdle of my town" style="width: 100%; height: auto;">
      <p style="margin-top: 8px;">Puzzle by Eric Dowdle of my town</p>
    </div>
  </div>
</main>
<div class="button-container">
  <button class="styled-button" onclick="greetUser()">Say Hello!</button>
</div>

<?php
$footerPath = __DIR__ . '/footer.php';
echo "<!-- Footer path: $footerPath -->";
echo "<!-- Footer exists: " . (file_exists($footerPath) ? "YES" : "NO") . " -->";
require $footerPath;
?>

