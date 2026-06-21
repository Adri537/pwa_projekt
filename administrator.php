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

if(isset($_POST["delete"])){

    $id = $_POST["delete_id"];

    $stmt = $b_kon->prepare("DELETE FROM vijest WHERE Id = ?");
    $stmt->bind_param("i", $id);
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
    <?php
$stmt = $b_kon->prepare("SELECT Id, Naslov, Datum FROM vijest ORDER BY Datum DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

    <table>
    <tr>
        <th>ID</th>
        <th>Naslov</th>
        <th>Datum</th>
        <th>Akcija</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row["Id"]; ?></td>
        <td><?php echo $row["Naslov"]; ?></td>
        <td><?php echo $row["Datum"]; ?></td>
        <td>
            <a href="administratorch.php?editid=<?php echo $row["Id"]; ?>">
                <button>Edit</button>
            </a>

            <form method="POST" style="display:inline;">
                <input type="hidden" name="delete_id" value="<?php echo $row["Id"]; ?>">
                <button type="submit" name="delete">Delete</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>

</main>
<footer>
    <p>© 2019 NEWSWEEK | Ime | email@email.com</p>
</footer>

</body>
</html>

