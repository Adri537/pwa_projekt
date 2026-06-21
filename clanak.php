<?php

$serverime = "localhost";
$username = "root";
$password = "";
$basename = "projekt";

$id = $_GET['id'];

$b_kon = new mysqli($serverime, $username, $password, $basename);

if($b_kon->connect_error){
   die("Nema konekcije: " . $b_kon->connect_error);
}



$datum = date("Y-m-d");

$stmt = $b_kon->prepare("SELECT * FROM vijest WHERE id = ? AND Arhiva = 0");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

$row = $res->fetch_assoc();

?>



<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>News Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="top-bar">
        <p><?php echo $datum?></p>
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

<main class="article-container">

        <h3><?php echo $row['Kategorija']?></h3>

        <h2 class="title">
         <?php echo $row['Naslov']?>
        </h2>

        <h4><?php echo $row['Datum']?></h4>
      <img src="uploads/<?php echo $row['Slika']; ?>" alt="slika" class="main-img">
       <div class="text">
            <p>
              <?php echo $row['Tekst']?>
            </p>
      </div>

    </section>

</main>
<footer>
    <p>© 2026 NEWSWEEK | Ime | email@email.com</p>
</footer>
</body>
</html>