<!-- <form method="post" id="qteform1" action="get">
    <div class="row form-input">
        <div class="col-lg-12">
            <div class="contactno">
                <h2>Get a Free Quotes</h2>
                <p>Best Packers Movers in Kolkata, <?= $phonehtml ?></p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <label for="">Name*</label>
                <input type="text" name="name" placeholder="Name">
            </div>
            <div class="col-lg-4">
                <label for="">Phone Number*</label>
                <input type="text" name="phone" placeholder="Mobile Number">
            </div>
            <div class="col-lg-4">
                <label for="">Moving From</label>
                <input type="text" name="mf" placeholder="From City">
            </div>
            <div class="col-lg-4">
                <label for="">Moving To</label>
                <input type="text" name="mt" placeholder=" To City">
            </div>
            <div class="col-lg-4">
                <label for="">Email</label>
                <input type="email" name="email" placeholder="Email Address">
            </div>
            <div class="col-lg-4 form-input">
                <div id="result4"></div>
                <input id="formsubmitbtn" type="button" value="Submit" name="submit-form" class="success">
            </div>
        </div>
    </div>
</form> -->
<form method="post" id="qteform1" action="get" id="contact-form">
<div class="row form-input">
        <div class="col-lg-12">
            <div class="contactno">
                <h2>Get a Free Quotes</h2>
                <p>Best Packers Movers in Kolkata, <?= $phonehtml ?></p>
            </div>
        </div>
        <div class="form-group col-lg-4">
            <div class="input-outer">
            <label for="">Name*</label>
                <input type="text" name="name" placeholder="Full Name" />
            </div>
        </div>
        <div class="form-group col-lg-4">
            <div class="input-outer">
            <label for="">Phone Number*</label>
                <input type="text" name="phone" placeholder="Phone No." />
            </div>
        </div>
        <div class="form-group col-lg-4">
            <div class="input-outer">
            <label for="">Moving From</label>
                <input type="text" name="mf" placeholder="Moving From" />
            </div>
        </div>
        <div class="form-group col-lg-4">
            <div class="input-outer">
            <label for="">Moving To</label>
                <input type="text" name="mt" placeholder="Moving To" />
            </div>
        </div>
        <div class="form-group col-lg-4">
            <div class="input-outer">
            <label for="">Email*</label>
                <input type="email" name="email" placeholder="Email Address" />
            </div>
        </div>
        <div class="form-group col-lg-4 mt-3">
        <div id="result4"></div>
            <button class="theme-btn btn-style-one w-100" id="submitbtn4" type="button" name="submit-form"><span class="btn-title">Submit</span></button>
        </div>

    </div>
</form>
<script>
    $(function () {
        $('#submitbtn4').click(function () {
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('contacts/booking') ?>",
                data: $("#qteform1").serialize(),
                beforeSend: function () {
                    $('#result4').html('<p style="color:red;">Please wait...</p>');
                },
                success: function (data) {
                    $('#result4').empty();
                    $('#result4').html(data);
                }
            });
        });
    });
</script>
<style>
    .phonetitle {
        font-size: 30px;
    }

    .bi-telephone-fill {
        font-size: 24px;
        /* Adjust the size as needed */
        color: #da251c;
        /* Set your desired color */
    }

    .success {
        background-color: #da251c;
        color: white;
        font-weight: bold;
    }

    input::placeholder {
        opacity: 1;
    }

    input:focus::placeholder {
        opacity: 1;
    }

    .contactno {
        color: white;
    }

    input.focused::placeholder {
        opacity: 1;
    }

    input {
        width: 90%;
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #fff;
        margin-bottom: 10px !important;
    }

    .form-input {
        line-height: 1.5;

    }
</style>