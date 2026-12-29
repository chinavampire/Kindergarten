<?php
$referrer=$_GET['referrer'];


$sql = "select * from $accounttable where account=? and privilege='classroom'";
$params =[];
$params[] = array('type'=>'s','value'=>$referrer);
$got=gotomysql($sql,$params);  



if ($got->num_rows>0) 
{  

print <<<EOT





            <section class=" contact section-padding" id="contact">
                <div class="container">
                    <div class="row">
                        
                        <div class="col-lg-7 col-12 mx-auto">

                            <form action="index.php?action=login" method="post" class="contact-form" id="thisform" onSubmit="return checkexistance(this,'user');">
                                      	            <h3 class="text-center">$signup_title_top</h3>
                                                    <input type="hidden" name="referrer" value="$referrer" />

                                <div class="row">
                                    
                                    <div class="col-lg-6 col-6">
                                        <label class="form-label">$signup_title_Account</label>
                                        <input type="text" name="account" id="account" class="form-control" maxlength="30" required >
                                    </div>

                                    <div class="col-lg-6 col-6">
                                        <label class="form-label">$signup_title_Password </label>
                                        <input type="password" class="form-control" id="n_password" name="n_password" required maxlength="30" >
                                    </div>
                                    <div class="col-lg-6 col-6">
                                        <label class="form-label">$signup_title_repass </label>
                                        <input type="password" class="form-control" id="r_password" name="r_password" required maxlength="30" >
                                    </div>



                                </div>

                                <div class="col-lg-5 col-12 mx-auto mt-5">
                                    <button type="submit" class="btn btn-primary" name="submitsignup" >$signup_title_button</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </section>


EOT;
}
?>
