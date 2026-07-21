// Flight Booking System - Main JavaScript
$(document).ready(function() {
    // =========== STATE ===========
    const state = {
        selectedOutboundFlight: null,
        selectedReturnFlight: null,
        selectedSeats: [],
        passengers: [],
        tripType: 'one-way',
        passengersCount: 1,
        paymentMethod: null,
        totalAmount: 0,
        bookingData: null
    };

    // =========== DOM REFS ===========
    const tripType = $('#trip_type'),
        origin = $('#origin'),
        destination = $('#destination'),
        depDate = $('#departure_date'),
        retDate = $('#return_date'),
        retDateGroup = $('#return_date_group'),
        passengersCount = $('#passengers_count'),
        searchBtn = $('#searchflights'),
        flightResults = $('#flightresults'),
        flightsNotif = $('#flightsnotifications'),
        seatMap = $('#seatmap'),
        seatNotif = $('#seatnotifications'),
        confirmSeatsBtn = $('#confirmseats'),
        passengerForms = $('#passengerforms'),
        confirmPassengersBtn = $('#confirmpassengers'),
        summaryFlight = $('#summary_flight'),
        summaryDate = $('#summary_date'),
        summaryTime = $('#summary_time'),
        summaryTrip = $('#summary_trip'),
        summarySeats = $('#summary_seats'),
        summaryLuggage = $('#summary_luggage'),
        summaryTotal = $('#summary_total'),
        summaryCard = $('#bookingsummarycard'),
        confirmRef = $('#confirm_ref'),
        confirmDetails = $('#confirmdetails'),
        searchNotif = $('#searchnotifications');

    const steps = [1, 3, 4, 5, 6].map(n => $('#step' + n));
    const indicators = [1, 2, 3, 4, 5, 6].map(n => $('#step' + n + 'indicator'));

    // =========== INIT ===========
    loadAirports();
    setDefaultDates();
    setupEventListeners();

    // =========== FUNCTIONS ===========
    function setDefaultDates() {
        const today = new Date();
        const formatDate = (d) => d.toISOString().split('T')[0];
        depDate.val(formatDate(today));
        const nextWeek = new Date(today);
        nextWeek.setDate(nextWeek.getDate() + 7);
        retDate.val(formatDate(nextWeek));
    }

    function loadAirports() {
        $.getJSON('controllers/flightoperations.php', { getairports: true })
            .done(function(data) {
                let opts = '<option value="">Select airport</option>';
                data.forEach(function(ap) {
                    opts += `<option value="${ap.airportid}">${ap.cityname} - ${ap.airportname} (${ap.code})</option>`;
                });
                origin.html(opts);
                destination.html(opts);
            })
            .fail(function() {
                searchNotif.html('<div class="alert alert-danger">Failed to load airports</div>');
            });
    }

    function setupEventListeners() {
        // Trip type toggle
        tripType.on('change', function() {
            state.tripType = $(this).val();
            if (state.tripType === 'round-trip') {
                retDateGroup.slideDown();
            } else {
                retDateGroup.slideUp();
            }
        });

        // Prevent same origin/destination
        destination.on('change', function() {
            if ($(this).val() === origin.val() && $(this).val() !== '') {
                $(this).val('');
                flightsNotif.html('<div class="alert alert-warning">Destination cannot be the same as origin</div>');
            } else {
                flightsNotif.html('');
            }
        });
        origin.on('change', function() {
            if ($(this).val() === destination.val() && $(this).val() !== '') {
                destination.val('');
            }
        });

        // Search flights
        searchBtn.on('click', searchFlights);

        // My Bookings
        $('#mybookingslink').on('click', function(e) {
            e.preventDefault();
            loadMyBookings();
            $('#mybookingsmodal').modal('show');
        });

        // Book another
        $('#bookanother').on('click', resetBooking);

        // Confirm passengers
        confirmPassengersBtn.on('click', proceedToPayment);

        // M-Pesa payment
        $('#paywithmpesa').on('click', processMpesaPayment);

        // Visa payment
        $('#paywithvisa').on('click', processVisaPayment);

        // Confirm seats
        confirmSeatsBtn.on('click', confirmSeats);
    }

    // =========== STEP MANAGEMENT ===========
    function showStep(stepIndex) {
        // steps are 1,3,4,5,6 (step 2 is handled within step 1)
        const stepMap = [1, 3, 4, 5, 6];
        const target = stepMap.indexOf(stepIndex);
        steps.forEach((s, i) => {
            s.toggleClass('active', i === target);
        });
        indicators.forEach((ind, i) => {
            ind.removeClass('active completed');
            if (i < target) ind.addClass('completed');
            if (i === target) ind.addClass('active');
        });
        // Scroll to top
        $('html, body').animate({ scrollTop: 0 }, 300);
    }

    // =========== SEARCH FLIGHTS ===========
    function searchFlights() {
        const originVal = origin.val();
        const destVal = destination.val();
        const dateVal = depDate.val();
        const trip = tripType.val();
        const ret = trip === 'round-trip' ? retDate.val() : '';

        // Validation
        if (!originVal) { showError('Please select origin airport'); return; }
        if (!destVal) { showError('Please select destination airport'); return; }
        if (!dateVal) { showError('Please select departure date'); return; }
        if (trip === 'round-trip' && !ret) { showError('Please select return date'); return; }

        flightsNotif.html('<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Searching flights...</div>');

        $.getJSON('controllers/flightoperations.php', {
            searchflights: true,
            origin: originVal,
            destination: destVal,
            date: dateVal,
            trip_type: trip,
            return_date: ret
        }).done(function(data) {
            flightsNotif.html('');
            displayFlightResults(data, trip);
            showStep(1);
        }).fail(function() {
            flightsNotif.html('<div class="alert alert-danger">Search failed. Please try again.</div>');
        });
    }

    function showError(msg) {
        flightsNotif.html('<div class="alert alert-danger">' + msg + '</div>');
    }

    function displayFlightResults(data, trip) {
        const outbound = data.outbound || [];
        const returnFlights = data.return || [];

        let html = '';

        if (outbound.length === 0) {
            html = '<div class="alert alert-warning text-center">No flights found for this route and date.</div>';
            flightResults.html(html);
            return;
        }

        // Outbound flights
        html += '<h6 class="text-success mb-3"><i class="fas fa-plane-departure"></i> Outbound Flights</h6>';
        outbound.forEach(function(f) {
            const depTime = formatTime(f.departure_datetime);
            const arrTime = formatTime(f.arrival_datetime);
            const depDateFormatted = formatDateDisplay(f.departure_datetime);
            html += `
                <div class="flight-card" data-flightid="${f.flightid}" data-type="outbound" onclick="selectFlight(this, 'outbound')">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <img src="${f.logo || 'img/plane-icon.png'}" alt="${f.airlinename}" style="height: 40px; max-width: 80px;" onerror="this.style.display='none'">
                            <small class="d-block">${f.airlinename}</small>
                        </div>
                        <div class="col-md-2 text-center">
                            <strong>${f.flightno}</strong>
                        </div>
                        <div class="col-md-3 text-center">
                            <strong>${depTime}</strong>
                            <small class="d-block text-muted">${f.origin_city} (${f.origin_code})</small>
                        </div>
                        <div class="col-md-1 text-center">
                            <i class="fas fa-long-arrow-alt-right text-success"></i>
                        </div>
                        <div class="col-md-3 text-center">
                            <strong>${arrTime}</strong>
                            <small class="d-block text-muted">${f.dest_city} (${f.dest_code})</small>
                        </div>
                        <div class="col-md-1 text-center">
                            <strong class="text-success">KES ${formatNumber(f.price)}</strong>
                        </div>
                    </div>
                </div>
            `;
        });

        if (trip === 'round-trip') {
            html += '<hr><h6 class="text-primary mb-3 mt-4"><i class="fas fa-plane-arrival"></i> Return Flights</h6>';
            if (returnFlights.length === 0) {
                html += '<div class="alert alert-warning">No return flights found for this route and date.</div>';
            } else {
                returnFlights.forEach(function(f) {
                    const depTime = formatTime(f.departure_datetime);
                    const arrTime = formatTime(f.arrival_datetime);
                    html += `
                        <div class="flight-card" data-flightid="${f.flightid}" data-type="return" onclick="selectFlight(this, 'return')">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    <img src="${f.logo || 'img/plane-icon.png'}" alt="${f.airlinename}" style="height: 40px; max-width: 80px;" onerror="this.style.display='none'">
                                    <small class="d-block">${f.airlinename}</small>
                                </div>
                                <div class="col-md-2 text-center">
                                    <strong>${f.flightno}</strong>
                                </div>
                                <div class="col-md-3 text-center">
                                    <strong>${depTime}</strong>
                                    <small class="d-block text-muted">${f.origin_city} (${f.origin_code})</small>
                                </div>
                                <div class="col-md-1 text-center">
                                    <i class="fas fa-long-arrow-alt-right text-primary"></i>
                                </div>
                                <div class="col-md-3 text-center">
                                    <strong>${arrTime}</strong>
                                    <small class="d-block text-muted">${f.dest_city} (${f.dest_code})</small>
                                </div>
                                <div class="col-md-1 text-center">
                                    <strong class="text-primary">KES ${formatNumber(f.price)}</strong>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
        }

        flightResults.html(html);
    }

    // Make selectFlight globally accessible
    window.selectFlight = function(el, type) {
        // Deselect others of same type
        $(`.flight-card[data-type="${type}"]`).removeClass('selected');

        // Select this one
        $(el).addClass('selected');

        const flightid = $(el).data('flightid');

        if (type === 'outbound') {
            state.selectedOutboundFlight = flightid;
        } else {
            state.selectedReturnFlight = flightid;
        }

        // If outbound is selected, proceed to seat selection
        if (state.selectedOutboundFlight) {
            loadSeatMap(state.selectedOutboundFlight);
            showStep(3);
        }
    };

    // =========== SEAT SELECTION ===========
    function loadSeatMap(flightid) {
        seatMap.html('<p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading seats...</p>');

        // Get flight details for summary
        $.getJSON('controllers/flightoperations.php', {
            getflightdetails: true,
            flightid: flightid
        }).done(function(flightData) {
            if (flightData && flightData.length > 0) {
                const f = flightData[0];
                summaryFlight.text(f.flightno + ' - ' + f.airlinename);
                summaryDate.text(formatDateDisplay(f.departure_datetime));
                summaryTime.text(formatTime(f.departure_datetime) + ' - ' + formatTime(f.arrival_datetime));
                summaryTrip.text(state.tripType === 'round-trip' ? 'Round Trip' : 'One Way');

                state.outboundFlightData = f;

                if (state.tripType === 'round-trip' && state.selectedReturnFlight) {
                    $.getJSON('controllers/flightoperations.php', {
                        getflightdetails: true,
                        flightid: state.selectedReturnFlight
                    }).done(function(retData) {
                        if (retData && retData.length > 0) {
                            state.returnFlightData = retData[0];
                            calculateTotal();
                        }
                    });
                } else {
                    calculateTotal();
                }

                summaryCard.slideDown();
            }
        });

        // Get seats
        $.getJSON('controllers/flightoperations.php', {
            getflightseats: true,
            flightid: flightid
        }).done(function(seats) {
            if (!seats || seats.length === 0) {
                seatMap.html('<p class="text-danger">No seats available for this flight.</p>');
                return;
            }

            let html = '';
            // Group seats by class
            const economySeats = seats.filter(s => s.seat_class === 'economy');
            const businessSeats = seats.filter(s => s.seat_class === 'business');

            if (businessSeats.length > 0) {
                html += '<div class="mb-2"><small class="text-warning font-weight-bold">BUSINESS CLASS</small></div>';
                businessSeats.forEach(function(s) {
                    const booked = parseInt(s.is_booked) === 1;
                    html += `<div class="seat business ${booked ? 'booked' : ''}" data-seat="${s.seat_number}" data-class="${s.seat_class}" onclick="${booked ? '' : "toggleSeat(this)"}" title="${booked ? 'Already booked' : s.seat_number}">
                        ${s.seat_number}
                    </div>`;
                });
                html += '<div class="w-100 mb-3"></div>';
            }

            html += '<div class="mb-2"><small class="text-success font-weight-bold">ECONOMY CLASS</small></div>';
            economySeats.forEach(function(s) {
                const booked = parseInt(s.is_booked) === 1;
                html += `<div class="seat ${booked ? 'booked' : ''}" data-seat="${s.seat_number}" data-class="${s.seat_class}" onclick="${booked ? '' : "toggleSeat(this)"}" title="${booked ? 'Already booked' : s.seat_number}">
                    ${s.seat_number}
                </div>`;
            });

            seatMap.html(html);
            seatNotif.html(`<small class="text-muted">Select up to ${state.passengersCount} seat(s). Click a seat to select/deselect.</small>`);
        }).fail(function() {
            seatMap.html('<p class="text-danger">Failed to load seat map.</p>');
        });
    }

    // Make toggleSeat globally accessible
    window.toggleSeat = function(el) {
        const seat = $(el).data('seat');
        const idx = state.selectedSeats.indexOf(seat);

        if (idx > -1) {
            // Deselect
            state.selectedSeats.splice(idx, 1);
            $(el).removeClass('selected');
        } else {
            // Check max seats
            if (state.selectedSeats.length >= parseInt(state.passengersCount)) {
                seatNotif.html(`<div class="alert alert-warning">You can only select ${state.passengersCount} seat(s).</div>`);
                return;
            }
            state.selectedSeats.push(seat);
            $(el).addClass('selected');
            seatNotif.html('');
        }

        // Update button
        confirmSeatsBtn.prop('disabled', state.selectedSeats.length === 0);
        if (state.selectedSeats.length > 0) {
            confirmSeatsBtn.text(`Confirm ${state.selectedSeats.length} Seat(s)`);
        } else {
            confirmSeatsBtn.html('<i class="fas fa-check"></i> Confirm Seats');
        }

        // Update summary
        summarySeats.text(state.selectedSeats.join(', '));
        calculateTotal();
    };

    function confirmSeats() {
        state.passengers = [];
        const passengerCount = parseInt(passengersCount.val());
        state.passengersCount = passengerCount;

        // For each seat, if more passengers than seats, some don't have seats yet
        let html = '';
        for (let i = 0; i < passengerCount; i++) {
            const seatNum = state.selectedSeats[i] || 'To be assigned';
            const pIdx = i;
            html += `
                <div class="card mb-3">
                    <div class="card-header">
                        <h6>Passenger ${i + 1} ${seatNum !== 'To be assigned' ? '- Seat ' + seatNum : ''}</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col form-group">
                                <label>First Name *</label>
                                <input type="text" class="form-control form-control-sm pfirstname" data-idx="${pIdx}" placeholder="First name">
                            </div>
                            <div class="col form-group">
                                <label>Last Name *</label>
                                <input type="text" class="form-control form-control-sm plastname" data-idx="${pIdx}" placeholder="Last name">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input pluggage" data-idx="${pIdx}" id="luggage_${pIdx}">
                                    <label class="form-check-label" for="luggage_${pIdx}">Check-in Luggage (+KES 2,500)</label>
                                </div>
                            </div>
                            <div class="col form-group luggage-weight-group" id="luggage_weight_group_${pIdx}" style="display:none;">
                                <label>Luggage Weight (kg)</label>
                                <input type="number" class="form-control form-control-sm pluggageweight" data-idx="${pIdx}" value="23" min="1" max="32" step="1">
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        passengerForms.html(html);

        // Show/hide luggage weight on checkbox change
        $('.pluggage').on('change', function() {
            const idx = $(this).data('idx');
            $('#luggage_weight_group_' + idx).toggle($(this).is(':checked'));
            calculateTotal();
        });

        // Listen for luggage checkbox changes using delegation
        passengerForms.on('change', '.pluggage', function() {
            const idx = $(this).data('idx');
            $('#luggage_weight_group_' + idx).toggle($(this).is(':checked'));
            calculateTotal();
        });

        // Listen for all input changes to update total
        passengerForms.on('change input', '.pluggage, .pluggageweight', function() {
            calculateTotal();
        });

        showStep(4);
    }

    // =========== PASSENGERS & PROCEED TO PAYMENT ===========
    function proceedToPayment() {
        const passengers = [];
        let valid = true;

        $('.pfirstname').each(function() {
            const idx = $(this).data('idx');
            const firstname = $(this).val().trim();
            const lastname = $('.plastname[data-idx="' + idx + '"]').val().trim();
            const luggageChecked = $('.pluggage[data-idx="' + idx + '"]').is(':checked');
            const luggageWeight = luggageChecked ? parseFloat($('.pluggageweight[data-idx="' + idx + '"]').val() || 23) : 0;

            if (!firstname || !lastname) {
                valid = false;
                return false;
            }

            passengers.push({
                firstname: firstname,
                lastname: lastname,
                seat_number: state.selectedSeats[idx] || '',
                luggage_checked: luggageChecked,
                luggage_weight: luggageWeight
            });
        });

        if (!valid) {
            alert('Please fill in all passenger first and last names.');
            return;
        }

        state.passengers = passengers;
        calculateTotal();

        // Update summary
        let luggageInfo = '';
        passengers.forEach(function(p, i) {
            if (p.luggage_checked) {
                luggageInfo += p.firstname + ' checked (' + p.luggage_weight + 'kg), ';
            }
        });
        summaryLuggage.text(luggageInfo || 'None');
        summaryTotal.text(formatNumber(state.totalAmount));

        // Show payment step
        $('#mpesa_amount').text(formatNumber(state.totalAmount));
        $('#visa_amount').text(formatNumber(state.totalAmount));
        showStep(5);
    }

    function calculateTotal() {
        let total = 0;

        // Outbound flight price
        if (state.outboundFlightData) {
            total += parseFloat(state.outboundFlightData.price);
        }

        // Return flight price
        if (state.tripType === 'round-trip' && state.returnFlightData) {
            total += parseFloat(state.returnFlightData.price);
        }

        // Luggage fees (KES 2500 per checked bag)
        if (state.passengers && state.passengers.length > 0) {
            state.passengers.forEach(function(p) {
                if (p.luggage_checked) {
                    total += 2500;
                }
            });
        }

        state.totalAmount = total;
        summaryTotal.text(formatNumber(total));
    }

    // =========== PAYMENT ===========
    window.selectPayment = function(method) {
        state.paymentMethod = method;
        $('.payment-card').removeClass('selected');
        $('#' + method + 'payment').addClass('selected');
        $('#mpesaform, #visaform').hide();

        if (method === 'mpesa') {
            $('#mpesaform').slideDown();
        } else {
            $('#visaform').slideDown();
        }
    };

    function processMpesaPayment() {
        const phone = $('#mpesa_phone').val().trim();
        if (!phone) {
            $('#paymentnotifications').html('<div class="alert alert-danger">Please enter your M-Pesa phone number</div>');
            return;
        }

        $('#paymentnotifications').html('<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Processing M-Pesa payment...</div>');

        $.post('controllers/paymentoperations.php', {
            processmpesa: true,
            phone_number: phone,
            amount: state.totalAmount
        }, function(data) {
            if (isJSON(data)) {
                const result = JSON.parse(data);
                if (result.status === 'success') {
                    // Complete the booking
                    completeBooking({
                        payment_method: 'mpesa',
                        transaction_code: result.transaction_code,
                        phone_number: result.phone_number,
                        card_last_four: null
                    });
                } else {
                    $('#paymentnotifications').html('<div class="alert alert-danger">' + result.message + '</div>');
                }
            } else {
                $('#paymentnotifications').html('<div class="alert alert-danger">Payment failed: ' + data + '</div>');
            }
        });
    }

    function processVisaPayment() {
        const name = $('#cardholder_name').val().trim();
        const card = $('#card_number').val().trim();
        const expiry = $('#card_expiry').val().trim();
        const cvv = $('#card_cvv').val().trim();

        if (!name || !card || !expiry || !cvv) {
            $('#paymentnotifications').html('<div class="alert alert-danger">Please fill in all card details</div>');
            return;
        }

        $('#paymentnotifications').html('<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Processing card payment...</div>');

        $.post('controllers/paymentoperations.php', {
            processvisa: true,
            card_number: card,
            expiry: expiry,
            cvv: cvv,
            cardholder_name: name,
            amount: state.totalAmount
        }, function(data) {
            if (isJSON(data)) {
                const result = JSON.parse(data);
                if (result.status === 'success') {
                    completeBooking({
                        payment_method: 'visa',
                        transaction_code: result.transaction_code,
                        phone_number: null,
                        card_last_four: result.card_last_four
                    });
                } else {
                    $('#paymentnotifications').html('<div class="alert alert-danger">' + result.message + '</div>');
                }
            } else {
                $('#paymentnotifications').html('<div class="alert alert-danger">Payment failed: ' + data + '</div>');
            }
        });
    }

    function completeBooking(paymentData) {
        $('#paymentnotifications').html('<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Completing your booking...</div>');

        $.post('controllers/bookingoperations.php', {
            createbooking: true,
            flightid: state.selectedOutboundFlight,
            return_flightid: state.tripType === 'round-trip' ? state.selectedReturnFlight : 0,
            trip_type: state.tripType,
            total_amount: state.totalAmount,
            passengers: JSON.stringify(state.passengers),
            payment_data: JSON.stringify(paymentData)
        }, function(data) {
            if (isJSON(data)) {
                const result = JSON.parse(data);
                if (result.status === 'success') {
                    state.bookingData = result;
                    showConfirmation(result);
                } else {
                    $('#paymentnotifications').html('<div class="alert alert-danger">' + result.message + '</div>');
                }
            } else {
                $('#paymentnotifications').html('<div class="alert alert-danger">Booking failed: ' + data + '</div>');
            }
        });
    }

    function showConfirmation(data) {
        confirmRef.text(data.booking_ref);

        let html = `
            <div class="card">
                <div class="card-body">
                    <h6>Flight Details</h6>
                    <p class="mb-1"><strong>Flight:</strong> ${summaryFlight.text()}</p>
                    <p class="mb-1"><strong>Date:</strong> ${summaryDate.text()}</p>
                    <p class="mb-1"><strong>Time:</strong> ${summaryTime.text()}</p>
                    <p class="mb-1"><strong>Trip:</strong> ${summaryTrip.text()}</p>
                    <p class="mb-1"><strong>Seats:</strong> ${summarySeats.text()}</p>
                    <p class="mb-1"><strong>Passengers:</strong> ${state.passengers.map(p => p.firstname + ' ' + p.lastname).join(', ')}</p>
                    <hr>
                    <h5 class="text-success">Total Paid: KES ${summaryTotal.text()}</h5>
                    <p class="text-muted small">Payment Method: ${state.paymentMethod === 'mpesa' ? 'M-Pesa' : 'Visa/Mastercard'}</p>
                    <p class="text-muted small">Status: <span class="badge badge-success">Confirmed</span></p>
                </div>
            </div>
        `;

        confirmDetails.html(html);
        showStep(6);
    }

    // =========== MY BOOKINGS ===========
    function loadMyBookings() {
        $('#mybookingscontent').html('<p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading your bookings...</p>');

        $.getJSON('controllers/bookingoperations.php', {
            getuserbookings: true
        }).done(function(data) {
            if (!data || data.length === 0) {
                $('#mybookingscontent').html('<p class="text-center text-muted">You have no bookings yet.</p>');
                return;
            }

            let html = '<div class="table-responsive"><table class="table table-sm table-hover"><thead><tr><th>Ref</th><th>Flight</th><th>Route</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead><tbody>';

            data.forEach(function(b) {
                html += `<tr>
                    <td><strong>${b.booking_ref}</strong></td>
                    <td>${b.flightno}</td>
                    <td>${b.origin_code} → ${b.dest_code}</td>
                    <td>${formatDateDisplay(b.departure_datetime)}</td>
                    <td>KES ${formatNumber(b.total_amount)}</td>
                    <td><span class="badge badge-${b.status === 'confirmed' ? 'success' : 'warning'}">${b.status}</span></td>
                </tr>`;
            });

            html += '</tbody></table></div>';
            $('#mybookingscontent').html(html);
        }).fail(function() {
            $('#mybookingscontent').html('<p class="text-danger text-center">Failed to load bookings.</p>');
        });
    }

    // =========== RESET ===========
    function resetBooking() {
        state.selectedOutboundFlight = null;
        state.selectedReturnFlight = null;
        state.selectedSeats = [];
        state.passengers = [];
        state.paymentMethod = null;
        state.totalAmount = 0;
        state.bookingData = null;
        state.outboundFlightData = null;
        state.returnFlightData = null;

        summaryCard.slideUp();
        flightResults.html('<p class="text-muted text-center">Search for flights to see available options</p>');
        seatMap.html('');
        confirmSeatsBtn.prop('disabled', true);
        confirmSeatsBtn.html('<i class="fas fa-check"></i> Confirm Seats');
        $('#mpesaform, #visaform').hide();
        $('.payment-card').removeClass('selected');
        $('#paymentnotifications').html('');

        showStep(1);
    }

    // =========== UTILITY ===========
    function formatNumber(n) {
        return parseFloat(n).toLocaleString('en-KE', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
    }

    function formatTime(datetime) {
        const d = new Date(datetime);
        return d.toLocaleTimeString('en-KE', { hour: '2-digit', minute: '2-digit' });
    }

    function formatDateDisplay(datetime) {
        const d = new Date(datetime);
        return d.toLocaleDateString('en-KE', { year: 'numeric', month: 'short', day: 'numeric' });
    }
});

