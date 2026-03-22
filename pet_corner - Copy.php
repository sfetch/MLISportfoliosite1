<?php 
$pageTitle = "Pet Corner";
require __DIR__ . '/header.php'; 
?>

<main>
  <section>
    <h1>Meet My Fur Babies</h1>
    <p>
      Welcome to the coziest corner of my site! These are my pets — the true bosses of the house.
      They keep me company when I’m studying, coding, or just curled up with a good book.
    </p>
  </section>

  <section class="gallery">
    <figure>
      <img src="kitties.jpg" alt="Both Cats">
      <figcaption>Furley (orange) and Jasper (Tuxedo)</figcaption>
    </figure>
    <figure>
      <img src="jasper_mirror.jpg" alt="Jasper in the Mirror">
      <figcaption>My favorite picture of Jasper discovering his reflection</figcaption>
    </figure>
    <figure>
      <img src="furley_dork.jpg" alt="Upside Down Kitty">
      <figcaption>Furley just being a weirdo</figcaption>
    </figure>
    <figure>
      <img src="jasper_laptop.jpg" alt="Jasper on the laptop">
      <figcaption>If not for sits, why is it made of warm? 💤</figcaption>
    </figure>
    <figure>
      <img src="furley_grumpy.jpg" alt="Furley grumpy face">
      <figcaption>Ever feel like you should sleep with one eye open? Yeah, me too.</figcaption>
    </figure>
    <figure>
      <img src="jasper_door_mat.jpg" alt="Jasper on door mat">
      <figcaption>He's always so helpful</figcaption>
    </figure>
    <figure class="centered">
      <img src="furley_toy.jpg" alt="Furley with a toy">
      <figcaption>Caught him cuddling his toy 💕</figcaption>
    </figure>
  </section>

  <section class="fun-facts">
    <h2>Fun Facts</h2>
    <ul>
      <li>My family had a Sammoyed when we adopted Jasper. She taught him well; he is still very vocal and will yell at and argue with me often.</li>
      <li>Furley really gives meaning to the term scaredy-cat. He runs away as fast as he can every time I sneeze.</li>
      <li>They love looking out the screen door, judging the neighborhood.</li>
    </ul>
  </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>

