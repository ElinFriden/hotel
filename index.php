<?php

declare(strict_types=1);

require(__DIR__ . '/rooms.php');



if (isset($_POST['username'], $_POST['transferCode'])) {
    $username = $_POST['username'];
    $code = $_POST['transferCode'];

    if ($username === "" || $code === "") {
        echo "Please fill in the form";
    } else {
        echo "your username is $username and your code is $code";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>

<body>
    <header>
        <span>Hotel name</span>
        <nav>
            <a href="#">About us</a>
            <a href="#">Book your stay</a>
            <a href="#">Features</a>
        </nav>
        <img class="hero" src="" alt="">
        <button class="block">Book now</button>
    </header>
    <main>
        <section class="hotelrooms">
            <?php
            foreach ($rooms as $room => $data) : ?>
                <h2> <?= $room ?> </h2>
                <img src="<?= $data['img'] ?>" alt="<?= $data['alt'] ?>">
                <p> <?= $data['info'] ?> </p>
                <span> <?= $data['price'] ?></span>
            <?php endforeach ?>
        </section>
        <section class="formContainer">
            <form action="" method="post">
                <label for="username">Username</label>
                <input class="block" type="text" name="username" id="username">

                <label for="transferCode">transferCode</label>
                <input class="block" type="text" name="transferCode" id="transferCode">

                <label for="arrival">Arrival date</label>
                <input class="block" type="date" name="arrival" id="arrival" min="2027-01-01" max="2027-01-31">

                <label for="departure">Departure date</label>
                <input class="block" type="date" name="departure" id="departure" min="2027-01-01" max="2027-01-31">

                <label for="room">Room</label> <br>
                <select name="room" id="room">
                    <option value="economy">Economy</option>
                    <option value="standard">Standard</option>
                    <option value="luxury">Luxury</option>
                </select>

                <div class="featuresContainer">

                    <h3>Features</h3><br>
                    <input type="checkbox" id="value1" name="value1">
                    <label for="value1">Pool - 1$ </label>

                    <input type="checkbox" id="value2" name="value2">
                    <label for="value2">Bastu - 2$ </label> <br>

                </div>

                <button class="bookingBtn" type="submit">Make a reservation</button>

            </form>
        </section>
    </main>
    <footer></footer>
</body>

</html>