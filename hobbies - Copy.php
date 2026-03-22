<?php
$pageTitle = "Some of My Hobbies";
require __DIR__ . '/header.php';
?>

<main>
  <h2>Some of My Hobbies</h2>

  <div class="hobbies-flex">
    <div class="hobby-item">
      <h3>Reading</h3>
      <p>I'm a librarian, so naturally I love reading! I really enjoy most any fiction books. Reading helps me relax and it's a great way to escape into a different world.</p>
      <img src="cat_on_book.png" alt="Cat sitting on a book">
    </div>

    <div class="hobby-item">
      <h3>Singing</h3>
      <p>Singing is one of my favorite things to do. My brain is mostly made up of song lyrics and I will sing to anything, anywhere. Sometimes I don't realize I've been singing until someone tells me to stop.</p>
      <img src="singing_microphone.png" alt="Microphone for singing">
    </div>

    <div class="hobby-item">
      <h3>Card Making</h3>
      <p>Creating handmade cards is something I discovered I really enjoy a couple years ago. I enjoy designing cards for birthdays, holidays, special occasions, and anything else that comes up.</p>
      <img src="card_making.jpg" alt="Handmade greeting cards">
    </div>
  </div>

  <h2>More Things I Enjoy</h2>

  <section class="hobbies-grid">
    <div class="hobby-item">
      <h3>Water Activities</h3>
      <p>Swimming, and floating the river are some of my favorite ways to enjoy the summer</p>
      <img src="water.png" alt="People floating on a river" />
    </div>

    <div class="hobby-item">
      <h3>Games and Puzzles</h3>
      <p>I enjoy a variety of games and puzzles, from card games with friends to casual jigsaw puzzles at home.</p>
      <div class="dual-images">
        <img src="game.png" alt="Board game setup">
        <img src="puzzle.png" alt="Puzzle pieces">
      </div>
    </div>

    <div class="hobby-item">
      <h3>Movies</h3>
      <p>Watching movies is one of my favorite ways to unwind. I love a mix of genres, especially chick flicks and feel-good comedies.</p>
      <img src="movies.png" alt="Popcorn and film reel or movie night">
    </div>
  </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>


