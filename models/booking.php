<?php
    require_once("db.php");

    class booking extends db {

        function generateBookingRef() {
            $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            $ref = 'XP';
            for ($i = 0; $i < 6; $i++) {
                $ref .= $chars[rand(0, strlen($chars) - 1)];
            }
            // Check uniqueness
            $sql = "SELECT COUNT(*) AS cnt FROM bookings WHERE booking_ref = '{$ref}'";
            $rst = $this->getData($sql)->fetch();
            if ($rst['cnt'] > 0) {
                return $this->generateBookingRef();
            }
            return $ref;
        }

        function createBooking($userid, $flightid, $returnFlightid, $tripType, $totalAmount, $passengers, $paymentData) {
            $bookingRef = $this->generateBookingRef();
            $returnFlightIdVal = $returnFlightid ? $returnFlightid : 'NULL';

            $sql = "INSERT INTO bookings (booking_ref, userid, flightid, return_flightid, booking_date, trip_type, total_amount, status)
                    VALUES ('{$bookingRef}', {$userid}, {$flightid}, {$returnFlightIdVal}, NOW(), '{$tripType}', {$totalAmount}, 'confirmed')";
            
            $this->getData($sql);
            $bookingid = $this->connect()->lastInsertId();

            // Insert passengers
            foreach ($passengers as $passenger) {
                $firstname = $passenger['firstname'];
                $lastname = $passenger['lastname'];
                $seatNumber = $passenger['seat_number'];
                $luggageChecked = $passenger['luggage_checked'] ? 1 : 0;
                $luggageWeight = $passenger['luggage_weight'] ?: 0;

                $sqlPass = "INSERT INTO booking_passengers (bookingid, firstname, lastname, seat_number, luggage_checked, luggage_weight)
                            VALUES ({$bookingid}, '{$firstname}', '{$lastname}', '{$seatNumber}', {$luggageChecked}, {$luggageWeight})";
                $this->getData($sqlPass);

                // Mark seat as booked
                $sqlSeat = "UPDATE seats SET is_booked = 1 WHERE flightid = {$flightid} AND seat_number = '{$seatNumber}'";
                $this->getData($sqlSeat);

                if ($returnFlightid) {
                    $sqlSeatReturn = "UPDATE seats SET is_booked = 1 WHERE flightid = {$returnFlightid} AND seat_number = '{$seatNumber}'";
                    $this->getData($sqlSeatReturn);
                }
            }

            // Process payment
            $paymentMethod = $paymentData['payment_method'];
            $transactionCode = $paymentData['transaction_code'];
            $phoneNumber = $paymentData['phone_number'];
            $cardLastFour = $paymentData['card_last_four'];

            $phoneVal = $phoneNumber ? "'{$phoneNumber}'" : "NULL";
            $cardVal = $cardLastFour ? "'{$cardLastFour}'" : "NULL";
            $txnVal = $transactionCode ? "'{$transactionCode}'" : "NULL";

            $sqlPay = "INSERT INTO payments (bookingid, amount, payment_method, transaction_code, phone_number, card_last_four, payment_date, status)
                       VALUES ({$bookingid}, {$totalAmount}, '{$paymentMethod}', {$txnVal}, {$phoneVal}, {$cardVal}, NOW(), 'completed')";
            $this->getData($sqlPay);

            return json_encode([
                'status' => 'success',
                'message' => 'Booking confirmed successfully!',
                'booking_ref' => $bookingRef,
                'bookingid' => $bookingid
            ]);
        }

        function getUserBookings($userid) {
            $sql = "SELECT b.*, f.flightno, f.departure_datetime, f.arrival_datetime,
                    a.airlinename,
                    ap1.airportname AS origin_name, ap1.code AS origin_code,
                    ap2.airportname AS dest_name, ap2.code AS dest_code
                    FROM bookings b
                    JOIN flights f ON f.flightid = b.flightid
                    JOIN airlines a ON a.airlineid = f.airlineid
                    JOIN airports ap1 ON ap1.airportid = f.origin_airportid
                    JOIN airports ap2 ON ap2.airportid = f.dest_airportid
                    WHERE b.userid = {$userid}
                    ORDER BY b.booking_date DESC";
            return $this->getJSON($sql);
        }

        function getBookingDetails($bookingid) {
            $sql = "SELECT b.*, f.flightno, f.departure_datetime, f.arrival_datetime, f.price,
                    a.airlinename, a.logo,
                    ap1.airportname AS origin_name, ap1.code AS origin_code,
                    ap2.airportname AS dest_name, ap2.code AS dest_code,
                    c1.cityname AS origin_city, c2.cityname AS dest_city
                    FROM bookings b
                    JOIN flights f ON f.flightid = b.flightid
                    JOIN airlines a ON a.airlineid = f.airlineid
                    JOIN airports ap1 ON ap1.airportid = f.origin_airportid
                    JOIN airports ap2 ON ap2.airportid = f.dest_airportid
                    JOIN cities c1 ON c1.cityid = ap1.cityid
                    JOIN cities c2 ON c2.cityid = ap2.cityid
                    WHERE b.bookingid = {$bookingid}";
            return $this->getJSON($sql);
        }

        function getBookingPassengers($bookingid) {
            $sql = "SELECT * FROM booking_passengers WHERE bookingid = {$bookingid}";
            return $this->getJSON($sql);
        }
    }
?>

