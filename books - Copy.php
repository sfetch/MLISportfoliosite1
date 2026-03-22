<?php
$pageTitle = "My Favorite Books"; //  
require __DIR__ . '/header.php';
?>
<main>
  <h2>My Favorite Books</h2>

  <div class="books-grid">
    <div class="book-item">
      <p><em>The Five People You Meet in Heaven</em> by Mitch Albom</p>
      <img src="5_people.jpg" alt="The Five People You Meet in Heaven book cover">
    </div>

    <div class="book-item">
      <p><em>The Midnight Library</em> by Matt Haig</p>
      <img src="midnight_library.jpg" alt="The Midnight Library book cover">
    </div>

    <div class="book-item">
      <p><em>Garden Spells</em> by Sarah Addison Allen</p>
      <img src="garden_spells.jpg" alt="Garden Spells book cover">
    </div>
  </div>
</main>

<?php require __DIR__ . '/footer.php'; ?>
