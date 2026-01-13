<?php

require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;

// Démarrer la mise en mémoire tampon
ob_start();

// Inclure le CV (HTML)
include 'index.php';

// le contenu de cv . php est inséré dans la variable html
$html = ob_get_clean();

// // création du pdf
$dompdf = new Dompdf();

// chargement du contenu dans Dompdf
$dompdf->loadHtml($html);

// configuration du format
$pdf -> setPaper ( 'A4'); 

// Rendu du pdf
$dompdf->render();

// Envoye au navigateur
$dompdf->stream("cv.pdf");
