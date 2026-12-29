<?php

$title_top='URL:';
include($include_function_phpqrcode);
$errorCorrectionLevel = 'L';
$matrixPointSize = 12; 
$value ='http://'.$_SERVER["HTTP_HOST"].$_SERVER["SCRIPT_NAME"].'?action=signup&referrer='.$account;
$thispicpath='/img/qrcode/qrcode'.$account.'.png';
$qrcodeimagepath=$currentpath.$thispicpath;
QRcode::png($value, $qrcodeimagepath, $errorCorrectionLevel, $matrixPointSize, 2); 
$showqrcode=$currenturl.$thispicpath;



print <<<EOT
		<div class="text-center">
	            <h3>$title_top</h3>
	            <h5>$value</h5>
                    <img style="width:30%;" src="{$showqrcode}" >
	        </div>

EOT;


?>
