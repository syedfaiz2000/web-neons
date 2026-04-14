<?php include_once __DIR__ . '/../crm_inc/core/config.php'; ?>
<!DOCTYPE html>
<html>
  <head>

<?php
  include __DIR__ . '/include/header.php'
  ?>

<style>
    section.steps-seq ul li.first:after {
        background: linear-gradient(to right, #f70343, rgba(106, 29, 109, 0.8));
        color: #fff;
        text-align: center;
    }
</style>

<section class="page-title">
    <div class="container">
        <h1>Let's Get Started with Your Project</h1>
        <p>Please Provide the information requested below.</p>
    </div>
</section>

<section class="steps-seq">
    <div class="container">
        <ul id="progressbar">
            <li><h4>Step</h4></li>
            <li class="active"><h4>Step</h4></li>
            <li><h4>Step</h4></li>
        </ul>
    </div>
</section>


<section class="content-seq">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="row" style="display: flex;flex-wrap: wrap;">
                    <div class="col-md-12">
                        <form id="briefForm">
                            <input type="hidden" class="form-control" name="orders_meta[customer_name]"
                                   value="<?= getSessionValue('name', 'user_detail') ?>">
                            <div class="col-md-12 form-sec step-1-form logo-brief-form">
                                <h4 style="margin-bottom: 30px">WEB BRIEF</h4>
                                <ul>
                                    <li>
                                        <label>Are there any other decision-makers? Please specify</label>
                                        <input type="text" name="orders_meta[other_decision_makers]" class=""
                                               name="services" value="">
                                    </li>
                                   
                                    <li>
                                        <label>Tell us about your company, website address – or desired domain(s)</label>
                                        <input type="text" class="" name="orders_meta[website_address]" value="">
                                    </li>
                                    <li>
                                        <label>Please give us a brief overview of the company; what you do or produce?</label>
                                        <textarea name="orders_meta[company_overview]" class="form-control valid"
                                                  placeholder="" rows="10"
                                                  aria-required="true" aria-invalid="false"></textarea>
                                    </li>
                                    <li>
                                        <label>What is the purpose of this website?*</label>
                                    </li>
                                    <li>

                                        <input class="purpose1" type="radio" name="orders_meta[purpose]"
                                               value="BRING IN NEW CLIENTS TO YOUR BUSINESS" style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;"> bring in new clients to your business </label>
                                    </li>

                                    <li>
                                        <input class="purpose1" type="radio" name="orders_meta[purpose]"
                                               value="PROVIDE YOUR CUSTOMERS WITH INFORMATION ON A CERTAIN SUBJECT"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;"> provide your customers with information on a particular subject</label>
                                    </li>
                                    <li>
                                        <input class="purpose1" type="radio" name="orders_meta[purpose]"
                                               value="DELIVER NEWS OR CALENDAR OF EVENTS " style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;"> deliver news or calendar of events </label>
                                    </li>
                                    <li>
                                        <input class="purpose1" type="radio" name="orders_meta[purpose]"
                                               value="CREATE A BLOG THAT ADDRESSES SPECIFIC TOPICS OR INTERESTS"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">create a blog that addresses specific topics or interests </label>
                                    </li>
                                    <li>
                                        <input class="purpose1" type="radio" name="orders_meta[purpose]"
                                               value="SELL A PRODUCT OR PRODUCTS ONLINE" style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">sell a product or products online</label>
                                    </li>
                                    <li>
                                        <input class="purpose1" type="radio" name="orders_meta[purpose]"
                                               value="PROVIDE SUPPORT FOR CURRENT CLIENTS" style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">provide support for current clients</label>
                                    </li>

                                    <li>
                                        <input class="purpose1" type="radio" name="orders_meta[purpose]" value="OTHERS"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">others</label>
                                    </li>

                                    <li>
                                        <label>Do you have a time frame or deadline to get this site online?</label>
                                        <input type="text" class="form-control" name="orders_meta[deadline]"
                                               placeholder=""
                                               aria-required="true">
                                    </li>
                                    <li>
                                        <label>Target market</label>
                                    </li>
                                    <li>
                                        <label>Who will visit this site? Describe your potential clients.</label>
                                        <textarea name="orders_meta[clients]" class="form-control valid" placeholder=""
                                                  rows="10"
                                                  data-error="Type your message..." aria-required="true"
                                                  aria-invalid="false"></textarea>
                                    </li>
                                    <li>
                                        <label>Why do you believe site visitors should do business with you rather than with a competitor? What problem are you solving for them?</label>
                                        <textarea name="orders_meta[competitor]" class="form-control valid"
                                                  placeholder="" rows="10"
                                                  data-error="Type your message..." aria-required="true"
                                                  aria-invalid="false"></textarea>
                                    </li>

                                    <li>
                                        <label>What action(s) should the user perform when visiting your site? Please put an x next to the ones that apply to you (or) bold fonts.</label>
                                    </li>

                                    <li>
                                        <input class="visiting1" type="radio" name="orders_meta[visit]" value="CALL YOU"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">Call you</label>
                                    </li>

                                    <li>
                                        <input class="visiting1" type="radio" name="orders_meta[visit]"
                                               value=" FILL OUT A CONTACT FORM" style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;"> fill out a contact form</label>
                                    </li>

                                    <li>
                                        <input class="visiting1" type="radio" name="orders_meta[visit]"
                                               value="FILL OUT A QUOTE FORM"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;"> Fill out a quote form </label>
                                    </li>

                                    <li>
                                        <input class="visiting1" type="radio" name="orders_meta[visit]"
                                               value="SIGN UP FOR YOUR MAILING LIST" style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;"> Sign up for your mailing list </label>
                                    </li>

                                    <li>
                                        <input class="visiting1" type="radio" name="orders_meta[visit]"
                                               value="SEARCH FOR INFORMATION" style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">Search for information </label>
                                    </li>

                                    <li>
                                        <input class="visiting1" type="radio" name="orders_meta[visit]"
                                               value="PURCHASE A PRODUCT(S)"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">Purchase a product(s)</label>
                                    </li>

                                    <li>
                                        <input class="visiting1" type="radio" name="orders_meta[visit]" value="OTHERS"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">Others</label>
                                    </li>


                                    <li>
                                        <label>What are you offering? Make a list of all the sections/pages you think that you'll need. (samples below are just an example to get you started, please fill this out completely.)</label>
                                        <textarea name="orders_meta[offering]" class="form-control valid" placeholder=""
                                                  rows="10"
                                                  data-error="Type your message..." aria-required="true"
                                                  aria-invalid="false"></textarea>
                                    </li>

                                    <li>
                                        <label>Do you have the written content and images/photographs prepared for these pages?</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" name="orders_meta[written_content]" value="YES"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">yes</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" name="orders_meta[written_content]" value="NO" style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">no</label>
                                    </li>

                                    <li>
                                        <label>If not, will you need copywriting and photography services?</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="YES" name="orders_meta[copywrite]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">yes</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="NO" name="orders_meta[copywrite]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">no</label>
                                    </li>

                                    <li>
                                        <label>Are you willing to commit time/effort to learn how to use a content management system (cms) and edit your site?</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="YES" name="orders_meta[cms]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">yes</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="NO" name="orders_meta[cms]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">no</label>
                                    </li>
                                    <li>
                                        <label>Is this a site re-design?</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="YES" name="orders_meta[re-design]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">yes</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="NO" name="orders_meta[re-design]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">no</label>
                                    </li>

                                    <li>
                                        <label>If yes, can you please explain what is working and not working on your current site?</label>
                                        <textarea name="orders_meta[current_site]" class="form-control valid"
                                                  placeholder="" rows="10"
                                                  data-error="Type your message..." aria-required="true"
                                                  aria-invalid="false"></textarea>
                                    </li>

                                    <li>
                                        <label>Are you going to need it?</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="ECOMMERCE (SELL PRODUCTS)"
                                               name="orders_meta[going_to_need?]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">E-commerce (sell products)</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="MEMBERSHIP OF ANY KIND"
                                               name="orders_meta[going_to_need?]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">Membership of any kind</label>
                                    </li>

                                    <li>
                                        <label>People are coming to your new site for the first time. How do you want them to feel about your company?</label>
                                        <textarea name="orders_meta[When_user_visit_first_time]"
                                                  class="form-control valid" placeholder="" rows="10"
                                                  data-error="Type your message..." aria-required="true"
                                                  aria-invalid="false"></textarea>
                                    </li>

                                    <li>
                                        <label>If you do not already have a logo, are you going to need one designed?</label>
                                    </li>
                                    <li>
                                        <input class="" type="radio" value="YES" name="orders_meta[already_logo_design]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">yes</label>
                                    </li>

                                    <li>
                                        <label>Is there a specific look and feel that you have in mind?</label>
                                    </li>
                                    <li>
                                        <input class="" type="radio" value="YES"
                                               name="orders_meta[specific_look_n_feel]" style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">yes</label>
                                    </li>
                                    <li>
                                        <input class="" type="radio" value="NO" name="orders_meta[specific_look_n_feel]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">no</label>
                                    </li>
                                    <li>
                                        <h5>Website URL of your closest competitor</h5>
                                    </li>
                                    <li>
                                        <label>Please include at least three links to sites of your competitor. What do you like and don't like about them? What would you like to do differently?</label>
                                    </li>

                                    <li>
                                        <label for="inputType" class="control-label">Links 1</label>
                                        <input type="text" class="form-control"
                                               name="orders_meta[competition_web_link_1]" placeholder=""
                                               aria-required="true">
                                    </li>

                                    <li>
                                        <label for="inputType" class="control-label">Links 2</label>
                                        <input type="text" class="form-control"
                                               name="orders_meta[competition_web_link_2]" placeholder=""
                                               aria-required="true">
                                    </li>

                                    <li>
                                        <label for="inputType" class="control-label">Links 3</label>
                                        <input type="text" class="form-control"
                                               name="orders_meta[competition_web_link_3]" placeholder=""
                                               aria-required="true">
                                    </li>

                                    <li>
                                        <label for="inputType" class="control-label">Links 4</label>
                                        <input type="text" class="form-control"
                                               name="orders_meta[competition_web_link_4]" placeholder=""
                                               aria-required="true">
                                    </li>

                                    <li>
                                        <label>Description About the website you like</label>
                                        <textarea name="orders_meta[website_description]" class="form-control valid"
                                                  placeholder="" rows="10"
                                                  data-error="Type your message..." aria-required="true"
                                                  aria-invalid="false"></textarea>
                                    </li>
                                    <li>
                                        <h5>Marketing the site</h5>
                                    </li>
                                    <li>
                                        <label>How do people find out about your business right now?</label>
                                        <input type="text" class="form-control"
                                               name="orders_meta[how_people_find_my_business]" placeholder=""
                                               aria-required="true">
                                    </li>
                                    <li>
                                        <label>Address to market this site?</label>
                                        <input type="text" class="form-control"
                                               name="orders_meta[address_to_market_this_site]" placeholder=""
                                               aria-required="true">
                                    </li>

                                    <li>
                                        <label>Do you have any social network accounts setup?</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="FACEBOOK" name="orders_meta[social]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">Facebook</label>
                                    </li>

                                    <li>
                                        <input class="" type="radio" value="TWITTER" name="orders_meta[social]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">Twitter</label>
                                    </li>
                                    <li>
                                        <input class="" type="radio" value="OTHERS" name="orders_meta[social]"
                                               style="float: left;">
                                        <label class="checkLeft" for="styled-checkbox-1"
                                               style="float: left; padding-left: 5px;">Others</label>
                                    </li>

                                    <li>
                                        <label>
                                           Do you already own a domain name(s)?
                                        </label>
                                        <input type="text" class="form-control" name="orders_meta[own_domain_name]"
                                               placeholder=""
                                               aria-required="true">
                                    </li>

                                    <li>
                                        <label>Anything that you do not like, and we should avoid that in our design concept. (color, picture or some particular nature, etc.)</label>
                                        <input type="text" class="form-control" name="orders_meta[design_concept]"
                                               placeholder=""
                                               aria-required="true">
                                    </li>
                                    <li>
                                        <label>Address of the existing website, if any</label>
                                        <input type="text" class="form-control" name="orders_meta[existing_website]"
                                               placeholder=""
                                               aria-required="true">
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-12 form-sec ">
                                <ul>
                                    <li class="submit-btn">
                                        <div id="formResult"></div>
                                        <button type="submit" class="btn btn-red a-btn" id="briefFormBtn"
                                                name="briefForm" value='1'>Continue
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col-lg-3 sidebar">
                <h2><span>Need</span> Assistance?</h2>
                <ul>
                    <li><a href="tal:<?= SITE_PHONE_NUMBER_TEXT ?>">
                            <i class="fa fa-phone" aria-hidden="true"></i>
                            <span>Toll Free:</span> <?= SITE_PHONE_NUMBER_TEXT ?> 
                        </a> </li>
                    <li><a href="javascript:;" class="chat"><i class="fa fa-comments"
                                                                                             aria-hidden="true"></i>
                            <span>Live Chat:</span>with our design expert</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>


<?php
  include __DIR__ . '/include/footer.php'
  ?>
  <?php include __DIR__ . '/../crm_inc/brief-setup.php'; ?>