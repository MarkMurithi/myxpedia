<?php
    require_once("db.php");

    class flight extends db {

        function searchFlights($origin, $destination, $date, $tripType, $returnDate = null) {
            // Search outbound flights
            $sql = "SELECT f.*, a.airlinename, a.logo,
                    ap1.airportname AS origin_name, ap1.code AS origin_code,
                    ap2.airportname AS dest_name, ap2.code AS dest_code,
                    c1.cityname AS origin_city, c2.cityname AS dest_city
                    FROM flights f
                    JOIN airlines a ON a.airlineid = f.airlineid
                    JOIN airports ap1 ON ap1.airportid = f.origin_airportid
                    JOIN airports ap2 ON ap2.airportid = f.dest_airportid
                    JOIN cities c1 ON c1.cityid = ap1.cityid
                    JOIN cities c2 ON c2.cityid = ap2.cityid
                    WHERE f.origin_airportid = {$origin}
                    AND f.dest_airportid = {$destination}
                    AND DATE(f.departure_datetime) = '{$date}'
                    AND f.status = 'active'
                    ORDER BY f.departure_datetime";

            $data = [
                'outbound' => json_decode($this->getJSON($sql), true)
            ];

            // Search return flights if round trip
            if ($tripType === 'round-trip' && $returnDate) {
                $returnSql = "SELECT f.*, a.airlinename, a.logo,
                        ap1.airportname AS origin_name, ap1.code AS origin_code,
                        ap2.airportname AS dest_name, ap2.code AS dest_code,
                        c1.cityname AS origin_city, c2.cityname AS dest_city
                        FROM flights f
                        JOIN airlines a ON a.airlineid = f.airlineid
                        JOIN airports ap1 ON ap1.airportid = f.origin_airportid
                        JOIN airports ap2 ON ap2.airportid = f.dest_airportid
                        JOIN cities c1 ON c1.cityid = ap1.cityid
                        JOIN cities c2 ON c2.cityid = ap2.cityid
                        WHERE f.origin_airportid = {$destination}
                        AND f.dest_airportid = {$origin}
                        AND DATE(f.departure_datetime) = '{$returnDate}'
                        AND f.status = 'active'
                        ORDER BY f.departure_datetime";

                $data['return'] = json_decode($this->getJSON($returnSql), true);
            }

            return json_encode($data);
        }

        function getFlightDetails($flightid) {
            $sql = "SELECT f.*, a.airlinename, a.logo,
                    ap1.airportname AS origin_name, ap1.code AS origin_code,
                    ap2.airportname AS dest_name, ap2.code AS dest_code,
                    c1.cityname AS origin_city, c2.cityname AS dest_city
                    FROM flights f
                    JOIN airlines a ON a.airlineid = f.airlineid
                    JOIN airports ap1 ON ap1.airportid = f.origin_airportid
                    JOIN airports ap2 ON ap2.airportid = f.dest_airportid
                    JOIN cities c1 ON c1.cityid = ap1.cityid
                    JOIN cities c2 ON c2.cityid = ap2.cityid
                    WHERE f.flightid = {$flightid}";
            return $this->getJSON($sql);
        }

        function getFlightSeats($flightid) {
            $sql = "SELECT * FROM seats WHERE flightid = {$flightid} ORDER BY seat_number";
            return $this->getJSON($sql);
        }

        function getAirports() {
            $sql = "SELECT a.*, c.cityname, co.countryname
                    FROM airports a
                    JOIN cities c ON c.cityid = a.cityid
                    JOIN countries co ON co.countryid = c.countryid
                    ORDER BY c.cityname, a.airportname";
            return $this->getJSON($sql);
        }

        function updateSeatAvailability($flightid, $seatNumber, $booked) {
            $sql = "UPDATE seats SET is_booked = {$booked} WHERE flightid = {$flightid} AND seat_number = '{$seatNumber}'";
            $this->getData($sql);
        }
    }
?>

