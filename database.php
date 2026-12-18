<?php

$database = new PDO("sqlite:yrgopelago.db");

$statement = $database->query('select * from bookings where room_id = :room_id and check_in < :departure and check_out > :arrival');
