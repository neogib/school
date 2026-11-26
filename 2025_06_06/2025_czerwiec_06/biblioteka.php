<!doctype html>
<html lang="pl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Biblioteka miejska</title>
    <link rel="stylesheet" href="styl.css" />
</head>

<body>
    <header>
        <?php
        for ($i = 0; $i < 20; $i++) {
            echo "<img src='obraz.png'>";
        }
        ?>
    </header>
    <main>

        <section>
            <h2>Liryka</h2>
            <form action="biblioteka.php" method="post">
                <select name="kategoriaLiryka">
                    <?php
                    $connection = mysqli_connect("localhost", "root", "", "biblioteka");
                    $query = "SELECT id, tytul FROM ksiazka WHERE gatunek = 'liryka';";
                    $result = mysqli_query($connection, $query);
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<option value='{$row['id']}'>{$row['tytul']}</option>";
                    }
                    ?>
                </select>
                <button type="submit" name="liryka">Rezerwuj</button>
            </form>
            <?php
            if (isset($_POST["liryka"])) {
                $id = $_POST["kategoriaLiryka"];
                $query2 = "SELECT tytul FROM ksiazka WHERE id = $id;";
                $result2 = mysqli_query($connection, $query2);
                $title = mysqli_fetch_array($result2)["tytul"];
                echo "<p>Książka $title została zarezerwowana</p>";
                $update_query = "UPDATE ksiazka SET rezerwacja = 1 WHERE id = $id;";
                mysqli_query($connection, $update_query);
            }
            ?>
        </section>
        <section>
            <form action="biblioteka.php" method="post">
                <h2>Epika</h2>
                <select name="kategoriaEpika">
                    <?php
                    $query3 = "SELECT id, tytul FROM ksiazka WHERE gatunek = 'epika';";
                    $result3 = mysqli_query($connection, $query3);
                    while ($row = mysqli_fetch_array($result3)) {
                        echo "<option value='{$row['id']}'>{$row['tytul']}</option>";
                    }
                    ?>
                </select>
                <button type="submit" name="epika">Rezerwuj</button>
            </form>
            <?php
            if (isset($_POST["epika"])) {
                $id = $_POST["kategoriaEpika"];
                $query4 = "SELECT tytul FROM ksiazka WHERE id = $id;";
                $result4 = mysqli_query($connection, $query4);
                $title = mysqli_fetch_array($result4)["tytul"];
                echo "<p>Książka $title została zarezerwowana</p>";
                $update_query2 = "UPDATE ksiazka SET rezerwacja = 1 WHERE id = $id;";
                mysqli_query($connection, $update_query2);
            }

            ?>
        </section>
        <section>
            <form action="biblioteka.php" method="post">
                <h2>Dramat</h2>
                <select name="kategoriaDramat">
                    <?php
                    $connection = mysqli_connect("localhost", "root", "", "biblioteka");
                    $query5 = "SELECT id, tytul FROM ksiazka WHERE gatunek = 'dramat';";
                    $result5 = mysqli_query($connection, $query5);
                    while ($row = mysqli_fetch_array($result5)) {
                        echo "<option value='{$row['id']}'>{$row['tytul']}</option>";
                    }
                    ?>
                </select>
                <button type="submit" name="dramat">Rezerwuj</button>
            </form>
            <?php
            if (isset($_POST["dramat"])) {
                $id = $_POST["kategoriaDramat"];
                $query6 = "SELECT tytul FROM ksiazka WHERE id = $id;";
                $result6 = mysqli_query($connection, $query6);
                $title = mysqli_fetch_array($result6)["tytul"];
                echo "<p>Książka $title została zarezerwowana</p>";
                $update_query3 = "UPDATE ksiazka SET rezerwacja = 1 WHERE id = $id;";
                mysqli_query($connection, $update_query3);
            }
            ?>
        </section>
        <section>
            <h2>Zaległe książki</h2>
            <ul>
                <?php
                $query7 = "SELECT tytul, id_cz, data_odd FROM ksiazka JOIN wypozyczenia ON wypozyczenia.id_ks = ksiazka.id ORDER BY data_odd LIMIT 15; ";
                $resutl7 = mysqli_query($connection, $query7);
                while ($row = mysqli_fetch_array($resutl7)) {

                    echo "<li>{$row['tytul']} {$row['id_cz']} {$row['data_odd']}</li>";
                }
                mysqli_close($connection);
                ?>
            </ul>
        </section>
    </main>
    <footer>
        <p> <strong>Autor: Wojciech Szczepański</strong></p>
    </footer>
</body>

</html>
