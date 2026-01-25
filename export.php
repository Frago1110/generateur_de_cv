<?php

require_once __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Accès interdit');
}

/* INFOS GÉNÉRALES */
$nom      = $_POST['name'] ?? '';
$prenom   = $_POST['first-name'] ?? '';
$titre    = $_POST['job-title'] ?? '';
$presentation = $_POST['presentation'] ?? '';

$email    = $_POST['email'] ?? '';
$telephone = $_POST['phone-number'] ?? '';
$adresse  = $_POST['adress'] ?? '';

/* PHOTO */

$photo = __DIR__ . '/assets/img/pexels-fauxels-3183183.jpg';
if (!empty($_FILES['photo']['tmp_name'])) {
    $photoData = file_get_contents($_FILES['photo']['tmp_name']);
    $photoBase64 = base64_encode($photoData);
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $_FILES['photo']['tmp_name']);
    finfo_close($finfo);
    $photo = 'data:' . $mimeType . ';base64,' . $photoBase64;
}

/* COMPÉTENCES */

$competences = [];
$skills_name = $_POST['skills_name'] ?? [];
$skill_levels = [];

foreach ($_POST as $key => $value) {
    if (strpos($key, 'skill_level_') === 0) {
        $index = str_replace('skill_level_', '', $key);
        $skill_levels[$index] = $value;
    }
}

foreach ($skills_name as $index => $skill) {
    if (!empty($skill)) {
        $competences[] = [
            'nom' => $skill,
            'niveau' => $skill_levels[$index] ?? 'Non spécifié'
        ];
    }
}

/* LANGUES */

$langues = [];
$languages_name  = $_POST['language_name'] ?? [];
$languages_level = $_POST['language_level'] ?? [];

foreach ($languages_name as $index => $langue) {
    if (!empty($langue)) {
        $langues[] = [
            'nom' => $langue,
            'niveau' => $languages_level[$index] ?? ''
        ];
    }
}

/* EXPÉRIENCES */

$experiences = [];
$exp_poste      = $_POST['exp_poste'] ?? [];
$exp_entreprise = $_POST['exp_entreprise'] ?? [];
$exp_desc       = $_POST['exp_description'] ?? [];
$exp_debut      = $_POST['exp_debut'] ?? [];
$exp_fin        = $_POST['exp_fin'] ?? [];

foreach ($exp_poste as $index => $poste) {
    if (!empty($poste)) {
        $experiences[] = [
            'poste' => $poste,
            'entreprise' => $exp_entreprise[$index] ?? '',
            'description' => $exp_desc[$index] ?? '',
            'debut' => $exp_debut[$index] ?? '',
            'fin' => $exp_fin[$index] ?? ''
        ];
    }
}

/* FORMATIONS */

$formations = [];
$form_titre = $_POST['form_titre'] ?? [];
$form_ecole = $_POST['form_ecole'] ?? [];
$form_debut = $_POST['form_debut'] ?? [];
$form_fin   = $_POST['form_fin'] ?? [];

foreach ($form_titre as $index => $titre_form) {
    if (!empty($titre_form)) {
        $formations[] = [
            'titre' => $titre_form,
            'ecole' => $form_ecole[$index] ?? '',
            'debut' => $form_debut[$index] ?? '',
            'fin' => $form_fin[$index] ?? ''
        ];
    }
}

/* GÉNÉRATION DU HTML */

ob_start();
include __DIR__ . '/templates/cv.php';
$html = ob_get_clean();

/* GÉNÉRATION DU PDF */

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream("CV_" . $nom . "_" . $prenom . ".pdf", [
    "Attachment" => true
]);