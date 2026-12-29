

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





function checkpwd(thisform) {
    var input_original_alert = "Please input the original password";
    var input_new_alert = "Please input the new password";
    var retype_alert = "Please retype the password";
    var not_match_alert = "Passwords do not match";
    var invalid_original_alert = "invalid original password";

    var original = document.getElementById("original").value;
    var newpass = document.getElementById("newpass").value;
    var repass = document.getElementById("repass").value;

    if (original == '') {
        alert(input_original_alert);
        thisform.original.focus();
        return false;
    }
    if (newpass == '') {
        alert(input_new_alert);
        thisform.newpass.focus();
        return false;
    }
    if (repass == '') {
        alert(retype_alert);
        thisform.repass.focus();
        return false;
    }
    if (newpass != repass) {
        alert(not_match_alert);
        thisform.repass.focus();
        return false;
    }

    var thisresult = "";

    $.ajax({
        type: "POST",
        dataType: "html",
        url: "ajax/chgpassword.php",
        async: false,
        data: $("#" + thisform.id).serialize(),
        success: function (result) {
            thisresult = result;
        },
        error: function () {
            alert("ERROR！");
            thisresult = "error";
        }
    });

    if ($.trim(thisresult) !== 'ok') {
        alert(invalid_original_alert);
        thisform.original.focus();
        return false;
    }

    return true; 
}
//check password




    function checkexistance(thisfrm,thisact) {


var not_match_alert=document.getElementById("not_match_alert").value;
var exist_alert=document.getElementById("exist_alert").value;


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

case result==="r_password":
showalert=not_match_alert;
break;

case $.trim(result)==="account" || $.trim(result)==="exist":
//use $.trim to compare defined word.
showalert=exist_alert;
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

var login_failed_alert=document.getElementById("login_failed_alert").value;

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