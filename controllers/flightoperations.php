<?php
    require_once("../models/flight.php");

    $flight = new flight();

    // Search flights
    if (isset($_GET['searchflights'])) {
        $origin = $_GET['origin'];
        $destination = $_GET['destination'];
        $date = $_GET['date'];
        $tripType = $_GET['trip_type'];
        $returnDate = isset($_GET['return_date']) ? $_GET['return_date'] : null;
        
        echo $flight->searchFlights($origin, $destination, $date, $tripType, $returnDate);
    }

    // Get flight details
    if (isset($_GET['getflightdetails'])) {
        $flightid = $_GET['flightid'];
        echo $flight->getFlightDetails($flightid);
    }

    // Get flight seats
    if (isset($_GET['getflightseats'])) {
        $flightid = $_GET['flightid'];
        echo $flight->getFlightSeats($flightid);
    }

    // Get all airports
    if (isset($_GET['getairports'])) {
        echo $flight->getAirports();
    }
?>

