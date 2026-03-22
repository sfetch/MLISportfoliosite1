
<?php
if (!isset($pageTitle)) {
    $pageTitle = "Hi, I'm Shannon";  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($pageTitle) . " | Hi, I'm Shannon!"; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="printing.css" media="print">
</head>
<body>
<header>
  <div class="header-flex">
    <h1><?php echo htmlspecialchars($pageTitle); ?></h1>
    <?php require __DIR__ . '/nav.php'; ?>
  </div>
</header>

