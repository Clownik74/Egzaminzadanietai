<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firma przewozowa</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Firma przewozowa Półdarmo</h1>
    </header>

    <nav>
    <a href="k1.png">kwerenda1</a>
    <a href="k2.png">kwerenda2</a>
    <a href="k3.png">kwerenda3</a>
    <a href="k4.png">kwerenda4</a>
    </nav>

    <main>
        <section id="lewa">
        <h2>Zadania do wykonania</h2>
        <table>
            <tr>
                
                <th>Zadania do wykonania</th>
                <th>Data realizacji</th>
                <th>Akcja</th>
                <?php
                    $conn = mysqli_connect("localhost","root","","przewozy");
                        if (isset($_GET['usun'])) {
                            $id = (int)$_GET['usun'];
                            $sql3 = "DELETE FROM zadania WHERE `zadania`.`id_zadania` = 2;"; 
                         mysqli_query($conn, $sql3);
                            }

                    $sql = "SELECT `id_zadania`,`zadanie`,`data` FROM `zadania`;";
                    $result = mysqli_query($conn,$sql);
                   
                    while ($row = mysqli_fetch_row($result)){
                        echo "<tr>";
                        echo "<td>$row[1]</td>";
                        echo "<td>$row[2]</td>";
                        echo "<td><a href='?usun=$row[0]'>Usuń</a></td>";
                        echo "</tr>";
                        
                    }
                    
                ?>
            </tr>
            </table>
            <form action="" method="post">
                <label for="zadanie">Zadanie do wykoania: </label>
                <input type="text" id="zadanie" name="zadanie">
                 <br>
                <label for="data">Data realizacji: </label>
                <input type="date" id="data" name="data">

                <button type="submit">Dodaj</button>
            </form>
        
        </section>
        
        <section id="prawa">
            <img src="auto.png" alt="auto firmowe">
            <h3>Nasza specjalność</h3>
            <ul>
                <li>Przeprowadzki</li>
                <li>Przewóz mebli</li>
                <li>Przesyłki gabarytowe</li>
                <li>Wynajem pojazdów</li>
                <li>Zakupy towarów</li>
            </ul>
        </section>
    </main>

    <footer>
            <p>Stornę wykonał: wojtek</p>
    </footer>
</body>
</html>