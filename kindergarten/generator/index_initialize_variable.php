<?php

if(isset($_GET['action'])){
$act=$_GET['action'];
switch(true){
case ($act==="logout"):
setcookie("account","",time()-1);
setcookie("password","",time()-1);
$account="";
$password="";
$_COOKIE['account']="";
$_COOKIE['password']="";
if (isset($_POST['changepassword']))
{
$act="login";
}
break;

default:
$default="";
}
}








if (isset($_POST['check_login']))
{
$account = $_POST['account'];
$password = $_POST['password'];
}
else
{

if (isset($_COOKIE['account']) and isset($_COOKIE['password']))
{
$account=$_COOKIE['account'];
$password=$_COOKIE['password'];
}
else
{
$account='';
$password='';
}

}







$verified=false;
$showlog="";
$privilege="";
$killmenu=false;
$killslider=false;
$thiscolored='';
$additionalparams=[];
$sql_expression='';


$include_generator_connection               =$currentpath.'/generator/connection.php';
$include_generator_index_verified           =$currentpath.'/generator/index_verified.php';
$include_generator_index_select_main        =$currentpath.'/generator/index_select_main.php';

$include_function_myfunction                =$currentpath.'/function/myfunction.php';
$include_function_phpqrcode                 =$currentpath.'/function/phpqrcode.php';

$include_template_home                      =$currentpath.'/template/home.php';
$include_template_procedure                 =$currentpath.'/template/procedure.php';
$include_template_header                    =$currentpath.'/template/header.php';
$include_template_footer                    =$currentpath.'/template/footer.php';

$include_template_message                   =$currentpath.'/template/message.php';
$include_template_singleclass               =$currentpath.'/template/singleclass.php';
$include_template_signup                    =$currentpath.'/template/signup.php';
$include_template_login                     =$currentpath.'/template/login.php';
$include_template_profile                   =$currentpath.'/template/profile.php';
$include_template_modifyclass               =$currentpath.'/template/modifyclass.php';
$include_template_changepassword            =$currentpath.'/template/changepassword.php';
$include_template_orders                    =$currentpath.'/template/orders.php';
$include_template_orderhistory              =$currentpath.'/template/orderhistory.php';
$include_template_myclasses                 =$currentpath.'/template/myclasses.php';
$include_template_myusers                   =$currentpath.'/template/myusers.php';
$include_template_invalid                   =$currentpath.'/template/invalid.php';
$include_template_shop                      =$currentpath.'/template/shop.php';
$include_template_singleitem                =$currentpath.'/template/singleitem.php';
$include_template_singleblog                =$currentpath.'/template/singleblog.php';
$include_template_newclass                  =$currentpath.'/template/newclass.php';
$include_template_newblog                   =$currentpath.'/template/newblog.php';
$include_template_newitem                   =$currentpath.'/template/newitem.php';
$include_template_modifyblog                =$currentpath.'/template/modifyblog.php';
$include_template_modifyportfolio           =$currentpath.'/template/modifyportfolio.php';
$include_template_modifymessage             =$currentpath.'/template/modifymessage.php';





//For Translation

$title                                      ='Kindergarten Management System';

$changePassword_Label_Password              ='Password';
$changePassword_Label_newPassword           ='New Password';
$changePassword_Label_rePassword            ='Re-type New Password';
$changePassword_Label_submit                ='save';

$classroom_search_placeholder_Keyword       ='Keyword';
$classroom_search_Button_submit             ='Search';
$classroom_thead_Name                       ='Name';
$classroom_thead_Nap                        ='Nap';
$classroom_thead_Poop                       ='Poop';
$classroom_thead_Note                       ='Note';
$classroom_Button_submit                    ='Update';

$edit_classroom_showalert_delete            ='Are you sure to delete it ?';
$edit_classroom_showalert_signout           ='All kid records of the classroom will move to history, are you sure?';
$edit_classroom_placeholder_new_Classroom   ='Name of Classroom';
$edit_classroom_Button_new_Classroom_submit ='Create';
$edit_classroom_thead_Classroom             ='Classroom';
$edit_classroom_thead_kid                   ='Kid(s)';

$showalert_delete                           ='Are you sure to delete ';
$edit_kid_search_placeholder_Keyword        ='Keyword';
$edit_kid_search_Button_submit              ='Search';
$edit_kid_thead_Name                        ='Name';
$edit_kid_thead_Classroom                   ='Classroom';

$header_menu_label_Login                    ='Login';
$header_menu_label_edit                     ='Edit';
$header_menu_label_edit_Classroom           ='Classroom';
$header_menu_label_edit_Kid                 ='Kid';
$header_menu_label_ChangePassword           ='ChangePassword';
$header_menu_label_Search                   ='Search';
$header_menu_label_History                  ='History';

$header_menu_label_Kids                     ='Kids';
$header_menu_label_invite                   ='Sign Up A New Kid';

$header_menu_label_info                     ='Info';


$title_filter_date='date';
$title_filter_date_start='starting date';
$title_filter_date_end='ending date';

$history_thead_Name                       ='Name';
$history_thead_Nap                        ='Nap';
$history_thead_Poop                       ='Poop';
$history_thead_Note                       ='Note';
$history_thead_Classroom                  ='Classroom';
$history_thead_Date                       ='Date';
$history_Button_submit                    ='Update';

$pagination_title_Next                    ='Next Page';
$pagination_title_All                     ='Show All';


$login_Label_Account              ='Account';
$login_Label_Password             ='Password';
$login_Button_submit              ='Login';

$signup_title_top='Sign Up';
$signup_title_Account='Account';
$signup_title_Password='Password';
$signup_title_repass='Re-Enter Password';
$signup_title_button='Submit';

$hidden_input_original_alert='Please input the original password';
$hidden_input_new_alert='Please input the new password';
$hidden_retype_alert='Please retype the password';
$hidden_not_match_alert='Passwords do not match';
$hidden_invalid_original_alert='invalid original password';

$hidden_exist_alert='Already exists !';

$hidden_login_failed_alert='Login failed!';


//For Translation




include($include_generator_connection);
include($include_function_myfunction);

?>