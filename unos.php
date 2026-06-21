<?php
$datum = date("Y-m-d");
?>


<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Unos vijesti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="top-bar">
        <p><?php echo $datum ?></p>
        <br>
        <h2><a href="registracija.php">Registracija</a></h2>
    </div>

    <h1 class="logo">Newsweek</h1>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="kategorija.php?kategorija=Sport">Sport</a></li>
            <li><a href="kategorija.php?kategorija=Politika">Politika</a></li>
            <li><a href="adminlog.php">Administracija</a></li>
            <li><a href="unos.php">Unos</a></li>
        </ul>
    </nav>
</header>

<main class="form-container">

    <h2>Unos nove vijesti</h2>

    <form action="skripta.php" method="POST" enctype="multipart/form-data">

        <label>Naslov:</label>
        <input type="text" name="naslov" required>

        <label>Kratki sadržaj:</label>
        <textarea name="krsa" rows="4" required></textarea>

        <label>Sadržaj vijesti:</label>
        <textarea name="tekst" rows="8" required></textarea>

        <label>Slika:</label>
         <input type="file" name="slika" accept="image/*">

         <label>Kategorija:</label>
         <input type="text" name="kategorija" required>

         <label class="checkbox">
            Spremiti u arhivu:
      <input type="checkbox" name="arhivachbox">
      
      </label>

         <div class="buttons">
    
    <button type="reset">Ponisti</button>
    <button name="submit" type="submit">Objavi</button>
</div>

    </form>

</main>

<footer>
    <p>© 2026 NEWSWEEK | Ime | email@email.com</p>
</footer>

</body>
</html>