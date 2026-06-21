
<?php

$serverime = "localhost";
$username = "root";
$password = "";
$basename = "projekt";

$kategorija = $_GET['kategorija'];

$b_kon = new mysqli($serverime, $username, $password, $basename);

if($b_kon->connect_error){
   die("Nema konekcije: " . $b_kon->connect_error);
}

$datum = date("Y-m-d");

$stmt = $b_kon->prepare("SELECT * FROM vijest WHERE Kategorija = ? AND Arhiva = 0");
$stmt->bind_param("s", $kategorija);
$stmt->execute();

$res = $stmt->get_result();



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

<main>
    
    <section>
    <h2><?php echo $kategorija; ?></h2>
        <div class="grid">
   <?php while($row = $res->fetch_assoc()){
      ?>
        
            <article>
                <img src="uploads/<?php echo $row['Slika']; ?>">
                <h3><a href="clanak.php?id=<?php echo $row['id']; ?>"><?php echo $row['Naslov']?></a></h3>
                <p><?php echo $row['Sažetak']?></p>
            </article>
        
       
   <?php
      }
   ?>
    </div>
    </section>

</main>

<footer>
    <p>© 2026 Newsweek | Ime | email@email.com</p>
</footer>

</body>
</html>