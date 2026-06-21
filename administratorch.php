<?php

$serverime = "localhost";
$username = "root";
$password = "";
$basename = "projekt";


$b_kon = new mysqli($serverime, $username, $password, $basename);

if($b_kon->connect_error){
   die("Nema konekcije: " . $b_kon->connect_error);
}

$datum = date("Y-m-d");

$id = $_GET["editid"];

$stmt = $b_kon->prepare("SELECT * FROM vijest WHERE Id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$res = $stmt->get_result();

$row = $res->fetch_assoc();

if(isset($_POST["submit_ch"])){
   $naslov = $_POST["naslov_ch"];
    $sazetak = $_POST["krsa_ch"];
    $tekst = $_POST["tekst_ch"];
    $kategorija = $_POST["kategorija_ch"];
    $arhiva = isset($_POST["arhivachbox_ch"]) ? 1 : 0;

    if(!empty($_FILES["slika_ch"]["name"])){
      $slika = $_FILES["slika_ch"]["name"];
      $tmp_putanja = $_FILES["slika_ch"]["tmp_name"];

      $target_dir = "uploads/";
      $target_file = $target_dir . $slika;

      move_uploaded_file($tmp_putanja, $target_file);

      $stmt = $b_kon->prepare("UPDATE vijest 
      SET Naslov = ?, Datum = ?, Sažetak = ?, Tekst = ?, Slika = ?, Kategorija = ?, Arhiva = ? 
      WHERE Id = ?");
      $stmt->bind_param("ssssssii",
            $naslov, $datum, $sazetak, $tekst, $slika, $kategorija, $arhiva, $id);
    }else{
      $stmt = $b_kon->prepare("UPDATE vijest 
      SET Naslov = ?, Datum = ?, Sažetak = ?, Tekst = ?, Kategorija = ?, Arhiva = ? 
      WHERE Id = ?");
      $stmt->bind_param("sssssii",
            $naslov, $datum, $sazetak, $tekst, $kategorija, $arhiva, $id);
    }
    $stmt->execute();
    header("Location: administrator.php");
    exit();
}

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

<main class="form-container">

    <h2>Unos nove vijesti</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Naslov:</label> 
        <textarea name="naslov_ch" rows="1" required><?php echo $row["Naslov"];?></textarea>

        <label>Kratki sadržaj:</label>
        <textarea name="krsa_ch" rows="4" required><?php echo $row["Sažetak"];?></textarea>

        <label>Sadržaj vijesti:</label>
        <textarea name="tekst_ch" rows="8" required><?php echo $row["Tekst"];?></textarea>

        <label>Slika:</label>
         <input type="file" name="slika_ch" accept="image/*">

         <label>Kategorija:</label>
        <textarea name="kategorija_ch" rows="1" required><?php echo $row["Kategorija"];?></textarea>

         <label class="checkbox">
            Spremiti u arhivu:
      <input type="checkbox" name="arhivachbox_ch">
      
      </label>

         <div class="buttons">
    
    <button name="submit_ch" type="submit">Promijeni</button>
</div>

    </form>

</main>
<footer>
    <p>© 2026 NEWSWEEK | Ime | email@email.com</p>
</footer>
</body>
</html>