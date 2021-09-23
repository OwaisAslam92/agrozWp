<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section interest-to-sell">
    <div class="container">
        <div class="interest-sell-wrapper">
            <div class="interest-heading">
                <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                    <h2>INTERESTED TO SELL AGROZ'S FRESH PRODUCE AT YOUR STORE/RESTAURANT?</h2>
                </div>
                <h4 class="interest-subheading" data-aos="fade-up" data-aos-duration="600">Contact us to learn more.</h4>
            </div>
            <div class="web-form interest-form" id="contactform">
                <div id="mail-status"></div>
                <div class="row">
                    <div class="col-lg-6" data-aos="fade-left" data-aos-duration="500">
                        <div class="form-group">
                            <span id="fulname-info" class="info"></span><br/>
                            <label>Name: <span style="color:red">*</span></label>
                            <input type="text" name="fulname" id="fulname" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-right" data-aos-duration="500">
                        <div class="form-group">
                            <span id="email-info" class="info"></span><br/>
                            <label>Email: <span style="color:red">*</span></label>
                            <input type="email" name="email" id="email" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-duration="600">
                        <div class="form-group">
                            <span id="phone-info" class="info"></span><br/>
                            <label>Phone Number: <span style="color:red">*</span></label>
                            <input type="tel" name="phone" id="phone" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-right" data-aos-duration="600">
                        <div class="form-group">
                            <span id="wish-info" class="info"></span><br/>
                            <label>Name of Restaurant or Store:</label>
                            <input type="text" name="wish" id="wish" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-duration="700">
                        <div class="form-group">
                            <label>Be part of our community. </label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="gridCheck">
                                <p class="form-check-label" for="gridCheck">
                                    Click here to subscribe to our monthly newsletter.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-lg-6" data-aos="fade-right" data-aos-duration="700">
                        <div class="form-group">
                            <div class="recaptcha-wrap">
                                <div class="g-recaptcha" data-sitekey="6Le_EkscAAAAAIDMvSRKpllRXfxiGntxjOU4TFWd"></div>
                            </div>
                        </div>
                    </div> -->
                    <div class="col-lg-12 d-flex justify-content-center" data-aos="fade-up" data-aos-duration="500">
                        <button type="submit" class="button curve-btn" onClick="sendContact();">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>