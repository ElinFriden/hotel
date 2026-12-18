<?php

declare(strict_types=1);

// var_dump($_POST);

if (isset($_POST['submit'])) {
    $username =  trim($_POST["username"] ?? "");
    $code = trim(htmlspecialchars($_POST["transferCode"] ?? ""));
    $roomtype = trim(htmlspecialchars($_POST["room"] ?? ""));
    $arrival = trim(htmlspecialchars($_POST["arrival"] ?? ""));
    $departure = trim(htmlspecialchars($_POST["departure"] ?? ""));

    if (empty($username)) {
        header("Location:/errorpage.html");
        exit();
    }

    if (empty($code)) {
        header("Location:/errorpage.html");
        exit();
    }

    if (empty($room)) {
        header("Location:/errorpage.html");
        exit();
    }

    if (empty($arrival)) {
        header("Location:/errorpage.html");
        exit();
    }

    if (empty($departure)) {
        header("Location:/errorpage.html");
        exit();
    }

    $arrivalDate = strtotime($arrival);
    $departureDate = strtotime($departure);

    if ($arrivalDate >= $departureDate) {
        header("Location:/errorpage.html");
    } else {
        echo "The booking is valid";
    }


    $pricePerNight = null;

    if ($roomtype === 'economy') {
        $pricePerNight = 1;
    };
    if ($roomtype === 'standard') {
        $pricePerNight = 2;
    };
    if ($roomtype === 'luxury') {
        $pricePerNight = 4;
    };

    $checkIn = new DateTime($arrival);

    $checkOut = new DateTime($departure);

    $interval = $checkIn->diff($checkOut);
    $numberOfNights = $interval->days;

    $totalPrice = $numberOfNights * $pricePerNight;

    echo "Your total price is $totalPrice $";
} 
// else {
//     header("Location:/index.php");
//     exit();
// }

    // $database = new PDO('sqlite:yrgopelago.db');
    // $statement = $database->query('select * from bookings where check_in = "2027-01-02"');
    // $dates = $statement->fetchAll(PDO::FETCH_ASSOC);
    // var_dump($dates);
