

function confirmurl(url,showalert) {

if (showalert)
{
var conf = confirm(showalert);
}
else
{
var conf = true;
}

if(conf)
{
window.location.href=url;
return true;
} 
else
{
return false;
}

                                   }
//confirm url





    function checkpwd(thisform,account,password) {
var input_original_alert="Please input the original password";
var input_new_alert="Please input the new password";
var retype_alert="Please retype the password";
var not_match_alert="Passwords do not match";
var invalid_original_alert="invalid original password";



        var original = document.getElementById("original").value;  
        var newpass = document.getElementById("newpass").value;  
        var repass = document.getElementById("repass").value;  



     if(original=='') {
      alert(input_original_alert);
      thisform.original.focus();
      return false;
      }
     if(newpass=='') {
      alert(input_new_alert);
      thisform.newpass.focus();
      return false;
      }
     if(repass=='') {
      alert(retype_alert);
      thisform.repass.focus();
      return false;
      }
     if(newpass!=repass) {
      alert(not_match_alert);
      thisform.repass.focus();
      return false;
      }
     if(original!=password) {
      alert(invalid_original_alert);
      thisform.original.focus();
      return false;
      }

}
//check password



    function checkexistance(thisfrm,thisact) {


var no_account_alert="Account do not exist!";
var sure_alert="Are you sure?";
var payment_cancel_alert="Payment canceled!";
var not_match_alert="Passwords do not match";
var exist_alert="Already exists !";
var no_teacher_alert="This teacher does not exist !";


var getfocusid="";
var showalert="";


            $.ajax({
                type: "POST",
                dataType: "html",
                url: "ajax/chk"+thisact+".php",
                async:false,
                data: $("#"+thisfrm.id).serialize(),
                success: function (result) {

getfocusid=result;

switch(true)
{
case !isNaN(result) && parseInt(result)<0:
showalert=no_account_alert;
getfocusid="account";
break;

case !isNaN(result) && parseInt(result)>=0:
$('#classprice').text(result);
var confirmclass=confirm(sure_alert);
if (!confirmclass)
{
getfocusid="account";
showalert=payment_cancel_alert;
}
else
{
getfocusid="";
}
break;

case result==="r_password":
showalert=not_match_alert;
break;

case $.trim(result)==="account" || $.trim(result)==="exist":
//use $.trim to compare defined word.
showalert=exist_alert;
break;

case $.trim(result)==="teacher":
//use $.trim to compare defined word.
showalert=no_teacher_alert;
break;

default:
}

                    console.log(result);
                    if (result.resultCode == 200) {
                        alert("SUCCESS");
                    }
                    ;
                },
                error : function() {
                    alert("ERROR！");
                }
            });


if ($.trim(getfocusid)!=="") {
alert (showalert);
eval("thisfrm."+getfocusid+".focus()");
return (false);
}
}

//check user



    function checklogin(thisfrm) {


            var showalert="";
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "ajax/chklogin.php",
                async:false,
                data: $("#"+thisfrm.id).serialize(),
                success: function (result) {
                    showalert=result;
                    console.log(result);
                    if (result.resultCode == 200) {
                        alert("SUCCESS");
                    }
                    ;
                },
                error : function() {
                    alert("ERROR！");
                }
            });
if ($.trim(showalert)!=="") {
alert (showalert);
return (false);
}
}
//checklogin



    function checkexistance(thisfrm,thisact) {


if (language_cn())
{
var no_account_alert="账号不存在!";
var sure_alert="是否确认?";
var payment_cancel_alert="支付已取消!";
var not_match_alert="密码输入不一致";
var exist_alert="已存在 !";
var no_teacher_alert="教师不存在 !";
}
else
{
var no_account_alert="Account do not exist!";
var sure_alert="Are you sure?";
var payment_cancel_alert="Payment canceled!";
var not_match_alert="Passwords do not match";
var exist_alert="Already exists !";
var no_teacher_alert="This teacher does not exist !";
}


var getfocusid="";
var showalert="";


            $.ajax({
                type: "POST",
                dataType: "html",
                url: "ajax/chk"+thisact+".php",
                async:false,
                data: $("#"+thisfrm.id).serialize(),
                success: function (result) {

getfocusid=result;

switch(true)
{
case !isNaN(result) && parseInt(result)<0:
showalert=no_account_alert;
getfocusid="account";
break;

case !isNaN(result) && parseInt(result)>=0:
$('#classprice').text(result);
var confirmclass=confirm(sure_alert);
if (!confirmclass)
{
getfocusid="account";
showalert=payment_cancel_alert;
}
else
{
getfocusid="";
}
break;

case result==="r_password":
showalert=not_match_alert;
break;

case $.trim(result)==="account" || $.trim(result)==="exist":
//use $.trim to compare defined word.
showalert=exist_alert;
break;

case $.trim(result)==="teacher":
//use $.trim to compare defined word.
showalert=no_teacher_alert;
break;

default:
}

                    console.log(result);
                    if (result.resultCode == 200) {
                        alert("SUCCESS");
                    }
                    ;
                },
                error : function() {
                    alert("ERROR！");
                }
            });


if ($.trim(getfocusid)!=="") {
alert (showalert);
eval("thisfrm."+getfocusid+".focus()");
return (false);
}
}

//check user