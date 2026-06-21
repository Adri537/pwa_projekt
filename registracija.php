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

    <h2>Registracija novog korisnika</h2>

    <form  method="POST" enctype="multipart/form-data">

        <label>Ime:</label>
        <input type="text" name="ime" required>

        <label>Prezime:</label>
        <input name="prezime" type="text" required></input>

        <label>Korisničko ime:</label>
        <input name="k_ime" type="text" required></input>
 

         <label>Lozinka:</label>
         <input type="password" name="lozinka" required>

         <label class="checkbox">
            Administrator
         <input type="checkbox" name="admin_box">
      
      </label>

         <div class="buttons">
    
    <button name="reg_submit" type="submit">Registriraj</button>
</div>

    </form>

    <br>
    <br>




<?php

if(isset($_POST["reg_submit"])){
   $ime = $_POST["ime"];
   $prezime = $_POST["prezime"];
   $k_ime = $_POST["k_ime"];
   $lozinka = $_POST["lozinka"];
   $admin = isset($_POST["admin_box"]) ? 1 : 0;
   
   $stmt = $b_kon->prepare("SELECT id FROM korisnik WHERE korisnicko_ime = ?");
   $stmt->bind_param("s", $k_ime);
   $stmt->execute();
   $stmt->store_result();

   if($stmt->num_rows > 0){
      echo "Korisničko ime već postoji!";
   } else {

      
      $lozinka_hash = password_hash($lozinka, PASSWORD_DEFAULT);

      $stmt = $b_kon->prepare("INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina)
         VALUES (?, ?, ?, ?, ?)");

      $stmt->bind_param("ssssi", $ime, $prezime, $k_ime, $lozinka_hash, $admin);
      $stmt->execute();
        $b_kon->close();
      echo "Registracija uspješna!";
   }
}




?>
</main>
<footer>
    <p>© 2026 NEWSWEEK | Ime | email@email.com</p>
</footer>
</body>
</html>