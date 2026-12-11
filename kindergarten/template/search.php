<?php


switch(true){
case ($privilege==="admin" and $verified):
$thisact='admin_kids';

break;

case ($privilege==="classroom" and $verified):
$thisact='classroom';
break;


default:
$thisact='login';
}




print <<<EOT

            <section class=" contact section-padding" id="contact">
                <div class="container">
                    <div class="row">
                        
                        <div class="col-lg-6 col-6 mx-auto">
                            <form action="index.php?action={$thisact}" method="post" class="contact-form">

                                <div class="row">
                                    <div class="col-lg-12 col-12">
                                        <label for="account" class="form-label">{$edit_kid_search_placeholder_Keyword}</label>
                                        <input type="text" name="Keyword" class="form-control" required>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-6 mx-auto mt-5">
                                    <button type="submit" class="btn btn-primary" name="submitSearch">{$edit_kid_search_Button_submit}</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </section>

EOT;
?>
