<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
    <div class="auto-container">
        <h1>Tracking Shipment</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= site_url('') ?>">Home</a></li>
            <li>Tracking Shipment</li>
        </ul>
    </div>
</section>
<style>
    /* Hide details by default */
    .tracking-details-card {
        display: none;
    }

    /* Progress Bar Tracking Styles */
    .tracking-progress {
        position: relative;
        padding: 20px 0;
    }

    .progress-bar-container {
        position: relative;
    }

    .progress {
        height: 8px;
        background-color: #e9ecef;
        border-radius: 4px;
        margin: 30px 0;
    }

    .progress-bar {
        background-color: #28a745;
        transition: width 0.5s ease;
    }

    .progress-steps {
        display: flex;
        justify-content: space-between;
        position: absolute;
        width: 100%;
        top: -15px;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .step-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 8px;
        border: 3px solid #fff;
    }

    .step-label {
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        margin-bottom: 4px;
    }

    .step-date {
        font-size: 11px;
        color: #6c757d;
        text-align: center;
    }

    .step.active .step-icon {
        background-color: #28a745;
        color: white;
    }

    .step.completed .step-icon {
        background-color: #28a745;
        color: white;
    }

    /* Table styles */
    .tracking-table table {
        width: 100%;
        border-collapse: collapse;
    }

    .tracking-table th {
        background-color: #f8f9fa;
        padding: 10px;
        text-align: left;
        border: 1px solid #dee2e6;
    }

    .tracking-table td {
        padding: 10px;
        border: 1px solid #dee2e6;
    }

    .tracking-table tr:nth-child(even) {
        background-color: #f8f9fa;
    }

    /* Shipment form inputs */
    .tracking-form input {
        border-radius: 4px;
    }

    /* Status message area */
    #statusMessage {
        margin-top: 10px;
    }

    /* Card styling for tracking details */
    .tracking-details-card .card {
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }

    @media(max-width: 768px) {

        .track-details-flex {
            display: flex;
            margin-bottom: 10px;
        }

    }

    .tracking-label {
        font-weight: 700;
    }
</style>


<div class="container py-5">
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-12 d-flex justify-content-center align-items-center">
            <div class="tracking-form mb-3 w-100">
                <form action="" id="tracking_form">
                    <label for="trackingNumber" class="form-label fw-bold">Enter Tracking Number</label>
                    <input type="text" class="form-control" id="trackingNumber" name="trackingNumber"
                        placeholder="123456">
                    <div id="statusMessage" class="mt-2"></div>
                    <button class="btn btn-success mt-3 me-2" id="tracking_submit">Submit</button>
                    <button type="reset" class="btn btn-danger mt-3">Clear</button>
                </form>

                <!-- Tracking Details (hidden until data loads) -->
                <div class="tracking-details-card mt-4" style="display: none;">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Tracking Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-2 track-details-flex">
                                    <p><span class="tracking-label">Customer Name: </span></p>
                                    <p id="customerName">
                                    </p>
                                </div>
                                <div class="col-md-2 track-details-flex">
                                    <p><span class="tracking-label">LR NO.: </span></p>
                                    <p id="lrNumber"></p>
                                </div>
                                <div class="col-md-2 track-details-flex">
                                    <p><span class="tracking-label">Shipment Type: </span></p>
                                    <p id="shipmentType"></p>
                                </div>
                                <div class="col-md-2 track-details-flex">
                                    <p><span class="tracking-label">ORIGIN: </span></p>
                                    <p id="origin"></p>
                                </div>
                                <div class="col-md-2 track-details-flex">
                                    <p><span class="tracking-label">DESTINATION: </span></p>
                                    <p id="destination"></p>
                                </div>
                                <div class="col-md-2 track-details-flex">
                                    <p><span class="tracking-label">Expected Delivery Date: </span></p>

                                    <span id="ex_del_date"></span> <i class="fa-solid fa-circle-check"
                                        style="color: green;"></i>
                                </div>
                            </div>

                            <!-- Progress Bar Tracking -->
                            <div class="tracking-progress mb-4">
                                <div class="progress-bar-container">
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                    </div>
                                    <div class="progress-steps">
                                        <div class="step step-processing">
                                            <div class="step-icon">1</div>
                                            <div class="step-label">Process</div>
                                            <div class="step-date" id="processing-date"></div>
                                        </div>
                                        <div class="step step-picked">
                                            <div class="step-icon">2</div>
                                            <div class="step-label">Picked</div>
                                            <div class="step-date" id="picked-date"></div>
                                        </div>
                                        <div class="step step-transit">
                                            <div class="step-icon">3</div>
                                            <div class="step-label">In Transit</div>
                                            <div class="step-date" id="transit-date"></div>
                                        </div>
                                        <div class="step step-delivered">
                                            <div class="step-icon">4</div>
                                            <div class="step-label">Delivered</div>
                                            <div class="step-date" id="delivered-date"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tracking Details Table -->
                            <div class="tracking-table mt-4">
                                <h6 class="border-bottom pb-2">TRACKING HISTORY</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>STATUS</th>
                                                <th>DATE</th>
                                                <th>EVENT</th>
                                            </tr>
                                        </thead>
                                        <tbody id="trackingTableBody">
                                            <!-- Table rows will be injected here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mt-4">
                                <p class="text-muted">For more details, Please call <a
                                        style="background-color: #28a745; padding: 2px; color: #fff;"
                                        href="<?= $phonehtml ?> ">
                                        <?= $phone ?>
                                    </a> or leave
                                    your
                                    <a style="text-decoration: underline;" href="<?= site_url('contacts') ?>">contact
                                        number / email
                                        id</a> and our representative will contact you.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    $(function () {
        const steps = {
            '1': 'Processing',
            '2': 'Picked',
            '3': 'In Transit',
            '4': 'Delivered',
        };

        $('#tracking_submit').click(function (e) {
            e.preventDefault();
            $('#statusMessage').html('<div class="alert alert-info">Please wait...</div>');
            $(this).prop('disabled', true);

            $.post("<?php echo site_url('contacts/tracking') ?>", $("#tracking_form").serialize(), function (
                response) {
                $('#tracking_submit').prop('disabled', false);
                $('#trackingTableBody').empty();

                if (response.status === 'success') {
                    // Show details section
                    $('.tracking-details-card').show();

                    // Populate details
                    $('#customerName').text(response.main.c_name);
                    $('#lrNumber').text(response.main.tracking_id);
                    $('#shipmentType').text(response.main.ship_type);
                    $('#origin').text(response.main.ship_from);
                    $('#destination').text(response.main.ship_to);
                    $('#ex_del_date').text(response.main.ex_del_date);

                    // Build map of fetched steps
                    const received = {};
                    if (Array.isArray(response.timeline)) {
                        response.timeline.forEach(item => {
                            received[item.type.toString()] = item;
                        });
                    }

                    // Update progress bar and steps
                    let progress = 0;
                    let activeStep = 0;

                    if (received['1']) {
                        progress = 25;
                        activeStep = 1;
                        $('.step-processing').addClass('completed');
                        $('#processing-date').text(received['1'].date);
                    }

                    if (received['2']) {
                        progress = 50;
                        activeStep = 2;
                        $('.step-picked').addClass('completed');
                        $('#picked-date').text(received['2'].date);
                    }

                    if (received['3']) {
                        progress = 75;
                        activeStep = 3;
                        $('.step-transit').addClass('completed');
                        $('#transit-date').text(received['3'].date);
                    }

                    if (received['4']) {
                        progress = 100;
                        activeStep = 4;
                        $('.step-delivered').addClass('completed');
                        $('#delivered-date').text(received['4'].date);
                    }

                    // Set active step
                    $(`.step:nth-child(${activeStep})`).addClass('active');

                    // Update progress bar width
                    $('.progress-bar').css('width', progress + '%');

                    // Build tracking table
                    if (Array.isArray(response.timeline)) {
                        response.timeline.forEach(item => {
                            $('#trackingTableBody').append(`
                                <tr>
                                    <td>${steps[item.type]}</td>
                                    <td>${item.date}</td>
                                    <td>${item.remarks}</td>
                                </tr>
                            `);
                        });
                    }

                    $('#statusMessage').empty();
                } else {
                    // Error: hide details, show message
                    $('.tracking-details-card').hide();
                    $('#statusMessage').html(
                        `<div class="alert alert-danger">${response.message}</div>`);
                }
            }, 'json');
        });

        // Clear resets everything
        $('button[type="reset"]').click(function () {
            $('#statusMessage').empty();
            $('.tracking-details-card').hide();
            $('.step').removeClass('active completed');
            $('.progress-bar').css('width', '0%');
            $('#gcNumber, #origin, #destination, #ex_del_date, #processing-date, #picked-date, #transit-date, #delivered-date')
                .text('');
            $('#trackingTableBody').empty();
        });
    });
</script>