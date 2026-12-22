<?php

declare(strict_types=1);

// if all fields in from are filled in, check to validate dates and calculate price

if (isset($_POST['submit'])) {
    $username =  trim($_POST["username"] ?? "");
    $code = trim(htmlspecialchars($_POST["transferCode"] ?? ""));
    $roomId = trim(htmlspecialchars($_POST["room"] ?? ""));
    $arrival = trim(htmlspecialchars($_POST["arrival"] ?? ""));
    $departure = trim(htmlspecialchars($_POST["departure"] ?? ""));

    if ($username === '' || $code === '' || $roomId === '' || $arrival === '' || $departure === '') {
        header("Location:/public/errorpage.html");
        exit();
    }

    $arrivalDate = strtotime($arrival);
    $departureDate = strtotime($departure);

    if ($arrivalDate >= $departureDate) {
        header("Location:/public/errorpage.html");
        exit();
    } else {
        $database = new PDO('sqlite:' . __DIR__ . '/../database/yrgopelago.db');

        $statement = $database->prepare(
            'select * 
            from bookings 
            where room_id = :room_id 
            and check_in < :departure 
            and check_out > :arrival'
        );

        $statement->execute([
            ':room_id' => $roomId,
            ':departure' => $departure,
            ':arrival' => $arrival
        ]);

        if ($statement->fetch()) {
            echo "The room is already booked";
            exit();
        }
    }


    $pricePerNight = null;

    if ($roomId === 'economy') {
        $pricePerNight = 1;
        $roomId = 1;
    } elseif ($roomId === 'standard') {
        $pricePerNight = 2;
        $roomId = 2;
    } elseif ($roomId === 'luxury') {
        $pricePerNight = 4;
        $roomId = 3;
    } else {
        header("Location: /public/errorpage.html");
        exit();
    }

    $checkIn = new DateTime($arrival);

    $checkOut = new DateTime($departure);

    $interval = $checkIn->diff($checkOut);
    $numberOfNights = $interval->days;

    $totalPrice = $numberOfNights * $pricePerNight;

    echo "Your total price is $totalPrice $";

    // insert statement to save booking in database

    $saveStatement = $database->prepare(
        'insert into bookings (check_in, check_out, room_id)
        values(:arrival, :departure, :room_id)'
    );

    $saveStatement->execute([
        ':arrival' => $arrival,
        ':departure' => $departure,
        ':room_id' => $roomId
    ]);

    echo "Your booking is saved";
} else {
    header('Location:' . __DIR__ . '/index.php');
}
