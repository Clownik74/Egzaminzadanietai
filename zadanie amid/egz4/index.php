<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biuro turystyczne</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <nav>
        <ul>
            <li>
            <a href="wczasy.html">Wczasy</a>
            <a href="wycieczki.html">Wycieczki</a>
            <a href="allinclusive.html">All inclusive</a>
            </li>
        </ul>
    </nav>
    <main>
        <aside>
            <h3>Twój cel wyprawy</h3>
            <form action="" method="post">
    <label for="miejsce">Miejsce wycieczki</label>
    <br>
    <select id="miejsce" name="miejsce">
        <?php
            $conn = mysqli_connect("localhost","root","","wyprawy");
            $sql = "SELECT nazwa FROM `miejsca` ORDER BY nazwa ASC;";
            $result = mysqli_query($conn,$sql);
            while ($row = mysqli_fetch_row($result)){
                echo "<option value='$row[0]'>$row[0]</option>";
            }
        ?>
    </select>

    <label for="dorosli">Ile dorosłych?</label>
    <input type="number" id="dorosli" name="dorosli">
    <br>
    <label for="dzieci">Ile dzieci?</label>
    <br>
    <input type="number" id="dzieci" name="dzieci">
    <br>
    <label for="termin">Termin</label>
    <br>
    <input type="date" id="termin" name="termin">
    <br>
    <button type="submit" name="symulacja">Symulacja ceny</button>
            </form>

            <h4>Koszt wycieczki</h4>
            <?php
            if (isset($_POST['symulacja'])) {
                $place = mysqli_real_escape_string($conn, $_POST['miejsce']);
                $adults = (int)$_POST['dorosli'];
                $children = (int)$_POST['dzieci'];
                $date = htmlspecialchars($_POST['termin']);

                $sql = "SELECT cena FROM `miejsca` WHERE nazwa = '$place';";
                $result = mysqli_query($conn, $sql);

                if ($row = mysqli_fetch_assoc($result)) {
                    $price = (float)$row['cena'];
                    $total = ($adults * $price) + ($children * ($price * 0.5));

                    echo "<p>W dniu: $date</p>";
                    echo "<p>$total złotych</p>";
                }
            }
            ?>
        </aside>

        
        <section>
            <h3>Wycieczki</h3>
            <?php
            $sql = "SELECT nazwa, cena, link_obraz FROM `miejsca` WHERE link_obraz LIKE '0%';";
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                $placeName = $row['nazwa'];
                $price = $row['cena'];
                $image = $row['link_obraz'];

                echo "<div class='wycieczka'>";
                echo "<img src='$image' alt='zdjęcie z wycieczki'>";
                echo "<h2>$placeName</h2>";
                echo "<p>$price</p>";
                echo "</div>";
            }

            mysqli_close($conn);
            ?>
        </section>
        
    </main>

    <footer>
        <p>Autor: Wojtek Snopek </p>
    </footer>
    
</body>
</html>