<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opony</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <main>
        <aside>
            <?php
                $conn = mysqli_connect("localhost","root","","opony");
                $sql = "SELECT * FROM `opony` ORDER BY cena LIMIT 10;";
                $result = mysqli_query($conn,$sql);
                while ($row = mysqli_fetch_assoc($result)){
                    if ($row['sezon'] == "letnia") {
                         $obraz = "lato.png";
                         } elseif ($row['sezon'] == "zimowa") {
                           $obraz = "zima.png";
                         } else {
                         $obraz = "uniwer.png";
                      }

                       echo "<div class='opona'>";
                    echo "<img src='$obraz' alt='opona'>";
                    echo "<h4>Opona: " . $row['producent'] . " " . $row['model'] . "</h4>";
                    echo "<h3>Cena: " . $row['cena'] . "</h3>";
                    echo "</div>";
                            
                }
            ?>
            <p><a href="https://opona.pl/">Więcej ofert</a></p>
        </aside>
        
        <div id="prawy">
            <section id="s1">
                <img src="opona.png" alt="Opona">
                <h2>Opona dnia</h2>
                
                <?php
                    $sql1 = "SELECT `producent`,`model`,`sezon`,`cena` FROM `opony` WHERE `nr_kat` = 9;";
                    $result1 = mysqli_query($conn,$sql1);
                    while ($row = mysqli_fetch_row($result1)){
                        echo "<h2>$row[0] model $row[1]</h2>";
                        echo "<h2>Sezon:  $row[2]</h2>";
                        echo "<h2>Tylko: $row[3] zł!</h2>";
                    }
                    
                ?>
            </section>

            <section id="s2">
                <h2>Najnowsze zamówienie</h2>
                    <?php
                        $sql2 = "SELECT zamowienie.id, zamowienie.ilosc, opony.model, opony.cena FROM zamowienie JOIN opony ON zamowienie.nr_kat = opony.nr_kat ORDER BY RAND() LIMIT 1;";
                        $result2 = mysqli_query($conn,$sql2);
                        while ($row = mysqli_fetch_assoc($result2)){
                            $total = $row['ilosc'] * $row['cena'];
                            echo "<h2>".$row['id']."  ".$row['ilosc']." sztuki modelu ".$row['model']."</h2>";
                            echo "<h2>Wartość zamówienia $total zł</h2>";
                            mysqli_close($conn);
                        }
                    ?>

            </section>
        </div>
    </main>
    <footer>
        <p>Stronę wykonał: wojtek</p>
    </footer>
</body>
</html>