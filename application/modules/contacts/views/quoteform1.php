<div class="form-column col-lg-12 col-md-12 col-sm-12 wow fadeInRight" data-wow-delay="300ms" >
    <div class="inner-column">
        <div class="contact-form">
            
            <form method="post" id="qteform" action="get" id="contact-form">
                <div class="row">
                  
                    <div class="form-group col-lg-6">
                        <div class="input-outer">
                            <input type="text" name="name" placeholder="Full Name" />
                            <span class="icon fa fa-user icon3" ></span>
                        </div>
                    </div>
                    <div class="form-group col-lg-6">
                        <div class="input-outer">
                            <input type="text" name="phone" placeholder="Phone No." />
                            <span class="icon fa fa-phone icon3"></span>
                        </div>
                    </div>
                    <div class="form-group col-lg-6">
                        <div class="input-outer">
                            <input type="text" name="mf" value="<?= @$city ?>" placeholder="Moving From" />
                            <span class="icon fa fa-map icon3"></span>
                        </div>
                    </div>
                    <div class="form-group col-lg-6">
                        <div class="input-outer">
                            <input type="text" name="mt" placeholder="Moving To" />
                            <span class="icon fa fa-map icon3"></span>
                        </div>
                    </div>
                    <div class="form-group col-lg-6">
                        <div class="input-outer">
                            <input type="email" name="email" placeholder="Email Address" />
                            <span class="icon fa fa-envelope-open icon3"></span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                        <select class="custom-select w-100" name="category">
                            <option value>Select Service</option>
                            <option value>Home Shifting</option>
                            <option value>Office Shifting </option>
                            <option value>Car Shifting</option>
                            <option value>Bike Shifting</option>
                            <option value>Other Services</option>
                        </select>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                        <div class="input-outer">
                            <textarea name="message" placeholder="Message"></textarea>
                            <span class="icon fa fa-envelope-open icon3"></span>
                        </div>
                    </div>
                    <div id="result3"></div>
                    <div class="form-group col-lg-12">
                        <button class="theme-btn btn-style-one" id="submitbtn3" type="button" name="submit-form"><span
                                class="btn-title">Submit Quote</span></button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(function () {
        $('#submitbtn3').click(function () {
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('contacts/booking') ?>",
                data: $("#qteform").serialize(),
                beforeSend: function () {
                    $('#result3').html('<p style="color:white;">Please wait...</p>');
                },
                success: function (data) {
                    $('#result3').empty();
                    $('#result3').html(data);
                }
            });
        });
    });
</script>
<style>
    .icon3{
        color: red!important;
    }
    .faqs-section .accordion-box .active-block .acc-btn {
        background-color: #242331;
        color: var(--theme-color-light);
        border-radius: 10px;
    }
    .alert-success{
        background-color: #ca1f27;
    }
    input::placeholder{
        color:black !important;
        font-weight: bold;
    }
    .input-outer textarea {
    color: black !important;
    font-weight: bold;
}

    .contact-form .form-group {
    margin-bottom: 10px!important;
}
</style>
