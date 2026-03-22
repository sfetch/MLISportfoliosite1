<?php
$pageTitle = "Contact Me";
include 'header.php';
?>

<main>
  <h1>Contact Me</h1>
  <p>If you have questions or comments, please fill out the form below:</p>

  <div class="contact-form">
    <form action="process_contact.php" method="post">
      <label for="name">Name:</label><br>
      <input type="text" id="name" name="name" required><br><br>

      <label for="email">Email:</label><br>
      <input type="email" id="email" name="email" required><br><br>

      <label for="message">Message:</label><br>
      <textarea id="message" name="message" rows="5" required></textarea><br><br>

      <input type="submit" value="Send">
    </form>
  </div>
</main>

<?php include 'footer.php'; ?>

