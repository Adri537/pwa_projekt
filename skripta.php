<?php

$serverime = "localhost";
$username = "root";
$password = "";
$basename = "projekt";


$b_kon = new mysqli($serverime, $username, $password, $basename);

if($b_kon->connect_error){
   die("Nema konekcije: " . $b_kon->connect_error);
}

if(isset($_POST["submit"])){
   $naslov = $_POST["naslov"];
   $datum = date("Y-m-d");
   $krsadrzaj = $_POST["krsa"];
   $sadrzaj = $_POST["tekst"];
   $kategorija = $_POST["kategorija"];
   $arhiva = isset($_POST["arhivachbox"]) ? 1 : 0;

$slika = $_FILES["slika"]["name"];
$tmp_putanja = $_FILES["slika"]["tmp_name"];

$target_dir = "uploads/";
$target_file = $target_dir . $slika;

move_uploaded_file($tmp_putanja, $target_file);
$stmt = $b_kon->prepare("INSERT INTO vijest (Datum, Naslov, Sažetak, Tekst, Slika, Kategorija, Arhiva)
                        VALUES (?, ?, ?, ?, ?, ?, ? )");
$stmt->bind_param("ssssssi", $datum, $naslov, $krsadrzaj, $sadrzaj, $slika, $kategorija, $arhiva);
$stmt->execute();
$b_kon->close();
   header("Location: unos.php");
}

?>