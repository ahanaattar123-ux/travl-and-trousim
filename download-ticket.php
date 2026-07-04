<?php

require 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;


$pdf=new Dompdf();


$html="

<h1>
VoyageX Travel Ticket
</h1>

<h3>
Booking Confirmed
</h3>

<p>
Thank you for booking with us.
</p>

";


$pdf->loadHtml($html);


$pdf->setPaper('A4');


$pdf->render();


$pdf->stream("ticket.pdf");

<img src="qr.php">
?>