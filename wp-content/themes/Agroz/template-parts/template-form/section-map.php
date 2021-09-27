
       <?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
       <section class="section findout-sec">
            <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                <h2><?php echo $pageFieldsData['sec_addr_heading']; ?></h2>
            </div>
            <div class="address-wrapper">
                <div class="address-line">
                    <div class="address-icon">
                        <img src="/assets/svg/pin-loc.svg" alt="">
                    </div>
                    <div class="add-txt">
                        <p>Mines 2 Outdoor Car Park South KL, Jalan Mines 2,</p>
                        <p>Mines Wellness City, 43300 Seri Kembangan, Selangor</p>
                    </div>

                </div>
            </div>
            <div class="agroz-box">
                <div class="agroz-container">
                    <div class="agroz-group-wrapper">
                        <div class="agroz-group-item">
                            <div class="agroz-icons-wrapper">
                                <div class="agroz-icons">
                                    <img src="/assets/svg/map-box.svg" alt="">
                                </div>
                                <div class="agroz-icons">
                                    <img src="/assets/svg/waze.svg" alt="">
                                </div>
                            </div>
                            <div class="agroz-group-text">
                                <p>:Agroz Group</p>
                            </div>
                        </div>
                        <div class="agroz-group-item"></div>
                    </div>
                    <div class="agroz-group-wrapper">
                        <div class="agroz-group-item">
                            <div class="agroz-icons-wrapper social-agroz">
                                <div class="agroz-icons">
                                    <a href="https://www.instagram.com/agrozgroup" target="_blank">
                                        <img src="/assets/svg/social-icons/insta-ricon.svg" alt="">
                                    </a>
                                </div>
                                <div class="agroz-icons">
                                    <a href="https://www.facebook.com/agrozgroup" target="_blank">
                                        <img src="/assets/svg/social-icons/fb-ricon.svg" alt="">
                                    </a>
                                </div>
                            </div>
                            <div class="agroz-group-text">
                                <p>:@agrozgroup</p>
                            </div>
                        </div>
                        <div class="agroz-group-item"></div>
                    </div>
                </div>
            </div>


            <div class="findout-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1992.1251822868687!2d101.71654800000002!3d3.027328!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x3c16d74941ea284f!2sMines%202!5e0!3m2!1sen!2sus!4v1631110887306!5m2!1sen!2sus" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </section>