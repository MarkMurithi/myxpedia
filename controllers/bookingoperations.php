<?php
    require_once("../models/booking.php");

    $booking = new booking();

    // Create a new booking
    if (isset($_POST['createbooking'])) {
        $userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : 0;
        
        if ($userid == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Please login first']);
            exit;
        }

        $flightid = $_POST['flightid'];
        $returnFlightid = isset($_POST['return_flightid']) && $_POST['return_flightid'] ? $_POST['return_flightid'] : null;
        $tripType = $_POST['trip_type'];
        $totalAmount = $_POST['total_amount'];
        $passengers = json_decode(stripcslashes($_POST['passengers']), true);
        $paymentData = json_decode(stripcslashes($_POST['payment_data']), true);

        echo $booking->createBooking($userid, $flightid, $returnFlightid, $tripType, $totalAmount, $passengers, $paymentData);
    }

    // Get user bookings
    if (isset($_GET['getuserbookings'])) {
        $userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : 0;
        if ($userid > 0) {
            echo $booking->getUserBookings($userid);
        } else {
            echo json_encode([]);
        }
    }

    // Get booking details
    if (isset($_GET['getbookingdetails'])) {
        $bookingid = $_GET['bookingid'];
        echo $booking->getBookingDetails($bookingid);
    }

    // Get booking passengers
    if (isset($_GET['getbookingpassengers'])) {
        $bookingid = $_GET['bookingid'];
        echo $booking->getBookingPassengers($bookingid);
    }
?>

