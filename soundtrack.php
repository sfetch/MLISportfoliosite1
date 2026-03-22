<?php
$pageTitle = "Soundtrack of a Life";
require __DIR__ . '/header.php';
?>

<main>

  <section>
    <h2>Welcome to My Soundtrack</h2>
    <p>
     My taste in music changes all the time, but these are a few songs that have been on repeat lately.
Whether they make me smile, think, or sing way too loudly in the car, they’re all part of my soundtrack right now.
    </p>
  </section>

  <section class="songs">
    <h2>Some of My Current Favorite Songs</h2>
    <ul>
      <li>Somewhere Over Laredo – Lainey Wilson</li>
      <li>Opalite – Taylor Swift</li>
      <li>Dale Jr. – Cole Swindell</li>
      <li>Symptom of Being Human – Shinedown</li>
      <li>Hard to Be Happy – Rob Thomas</li>
      <li>Measure – Corey Kent & Max McNown</li>
      <li>Girl You’re Taking Home – Ella Langley</li>
      <li>Camera – Ed Sheeran</li>
      <li>The Fall – Cody Johnson</li>
      <li>God & Guns N’ Roses – Tyler Braden</li>
    </ul>
  </section>

  <section>
  <img src="wordcloud.png" alt="Lyric Word Cloud">
</section>


<section class="memes">
  <h2>Some Fun, Relatable Music Memes 🎧</h2>
  <div class="meme-gallery">
    <?php
    $memes = [
      '90percent.jpg',
      'bohemian_rhapsody.jpg',
      'sing_car.jpg',
      'wrong_words.jpg',
      'conversation_song.jpg'
    ];

    foreach ($memes as $file) {
      echo '<figure>';
      echo '<img src="' . $file . '" alt="Music meme">';
      echo '</figure>';
    }
    ?>
  </div>
</section>

</main>

<?php require __DIR__ . '/footer.php'; ?>

