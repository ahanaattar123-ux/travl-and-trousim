<?php

include "phpqrcode/qrlib.php";


$text="VoyageX Booking Confirmed";


QRcode::png($text);

?>