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

    <h2>Ulogirajte se pomocu korisničkog imena i lozinke</h2>

    <form  method="POST" enctype="multipart/form-data">

        <label>Korisničko ime:</label>
        <input name="k_ime" type="text" required></input>
 

         <label>Lozinka:</label>
         <input type="password" name="lozinka" required></input>

         <div class="buttons">
    
    <button name="log_submit" type="submit">Ulogiraj se</button>
    
</div>
</form>

<br>
<br>



<?php

   if(isset($_POST["log_submit"])){
      $k_ime = $_POST["k_ime"];
      $lozinka = $_POST["lozinka"];

      $stmt = $b_kon->prepare("SELECT lozinka, razina FROM korisnik WHERE korisnicko_ime = ?");
      $stmt->bind_param("s", $k_ime);
      $stmt->execute();
      $stmt->store_result();

      if($stmt->num_rows > 0){
         $stmt->bind_result($hash_lozinka, $razina);
         $stmt->fetch();

         if(password_verify($lozinka, $hash_lozinka)){
            if($razina == 1){
            header("Location: administrator.php");
            }else{
               echo "$k_ime nemate pravo na administracijski pristup!";
            }
         }else{
             echo "Pogrešna lozinka!";
         }
      }else{
         echo "Korisničko ime ne postoji! Potrebno je se prvo registrirati.";
      }
   }


?>
</main>
</body>
</html>