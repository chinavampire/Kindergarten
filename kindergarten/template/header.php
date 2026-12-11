<?php

switch(true){
case ($privilege==="admin" and $verified):
$sql_expression.='';
$headermenu=

'
                                    <li>
                                        <a href="index.php?action=login">'.$header_menu_label_Login.'</a>
                                    </li>

                                        <li class="active">
                                            <a>'.$header_menu_label_edit.'</a>
                                            <div class="submenu mega-menu-1">
                                                <div class="mega-menu-1-column">
                                                    <ul>
                                                        <li>
                                                            <a href="index.php?action=edit_classroom">'.$header_menu_label_edit_Classroom.'</a>
                                                        </li>
                                                        <li>
                                                            <a href="index.php?action=edit_kid">'.$header_menu_label_edit_Kid.'</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>


                                    <li>
                                        <a href="index.php?action=changepassword">'.$header_menu_label_ChangePassword.'</a>
                                    </li>
                                    <li>
                                        <a href="index.php?action=history">'.$header_menu_label_History.'</a>
                                    </li>

';

break;

case ($privilege==="classroom" and $verified):
$sql_expression.=" and classroom=?";
$additionalparams[]=array('type'=>'s','value'=>$account);
$headermenu=

'
                                    <li>
                                        <a href="index.php?action=login">'.$header_menu_label_Login.'</a>
                                    </li>
                                    <li>
                                        <a href="index.php">'.$header_menu_label_Kids.'</a>
                                    </li>
                                    <li>
                                        <a href="index.php?action=changepassword">'.$header_menu_label_ChangePassword.'</a>
                                    </li>
                                    <li>
                                        <a href="index.php?action=invite">'.$header_menu_label_invite.'</a>
                                    </li>

';

break;


case ($privilege==="kid" and $verified):
$sql_expression.=" and account=?";
$additionalparams[]=array('type'=>'s','value'=>$account);
$headermenu=

'
                                    <li>
                                        <a href="index.php?action=login">'.$header_menu_label_Login.'</a>
                                    </li>
                                    <li>
                                        <a href="index.php">'.$header_menu_label_info.'</a>
                                    </li>
                                    <li>
                                        <a href="index.php?action=changepassword">'.$header_menu_label_ChangePassword.'</a>
                                    </li>
';

break;


default:
$sql_expression=" and 1>2";
$headermenu='<li><a href="index.php?action=login">'.$header_menu_label_Login.'</a></li>';
}










print <<<EOT

<!DOCTYPE html>
<html class="no-js" lang="">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>$title</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- favicon -->
        

        <!-- Google fonts -->
        <link href="static/css/css-Oxygen400700300.css" rel="stylesheet" type="text/css">
        <link href="static/css/css-Arimo400400italic700italic700.css" rel="stylesheet" type="text/css">

        <!-- style css -->
		 <link rel="stylesheet" href="static/css/bootstrap.min.css">
		 <link rel="stylesheet" href="static/css/animate.css">
		 <link rel="stylesheet" href="static/css/jquery-ui.min.css">
		 <link rel="stylesheet" href="static/css/meanmenu.min.css">
		 <link rel="stylesheet" href="static/css/owl.carousel.min.css">
		 <link rel="stylesheet" href="static/css/font-awesome.min.css">
		 <link rel="stylesheet" href="static/css/nivo-slider.css">
		 <link rel="stylesheet" href="static/css/preview.css">
		 <link rel="stylesheet" href="static/css/style.css">
		 <link rel="stylesheet" href="static/css/responsive.css">

<script src="https://kit.fontawesome.com/292b0732d2.js" crossorigin="anonymous"></script>

        <!-- modernizr js -->
        <script src="static/js/modernizr-2.8.3.min.js"></script>
    </head>
    <body>
        <!--[if lt IE 8]>
            <p class="browserupgrade">
                You are using an <strong>outdated</strong> browser. Please
                <a href="#">upgrade your browser</a> to
                improve your experience.
            </p>
        <![endif]-->

        <!-- Add your site or application content here -->

        <!-- header-area start -->
        <header class="header-area">
            <div class="header-bottom d-none d-lg-block">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="main-menu" >
                                <nav>
                                    <ul>

                                      $headermenu

                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- header-area end -->


        <!-- mobile-menu-area start -->
        <div class="mobile-menu-area d-lg-none">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mobile-menu">






                            <nav id="dropdown">
                                <ul>

                                  $headermenu

                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- mobile-menu-area end -->



        <!-- single-product-menu start -->
        <div class="single-product-menu">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="pro-menu">
                            <ul>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- single-product-menu end -->



<input type="hidden" id="input_original_alert" value="Please input the original password" >
<input type="hidden" id="input_new_alert" value="Please input the new password" >
<input type="hidden" id="retype_alert" value="Please retype the password" >
<input type="hidden" id="not_match_alert" value="Passwords do not match" >
<input type="hidden" id="invalid_original_alert" value="invalid original password" >
<input type="hidden" id="exist_alert" value="Already exists !" >
<input type="hidden" id="login_failed_alert" value="Login failed!" >





EOT;

?>
