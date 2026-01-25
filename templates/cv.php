<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            line-height: 1.5;
            color: #212529;
            font-family: "Montserrat" !important;
        }

        .cv-doc {
            background: white;
            padding: 2rem;
        }

        .header {
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 1rem;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: top;
        }

        .photo-cell {
            width: 140px;
            padding-right: 1rem;
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
        }


        .info-cell {
            padding-left: 0.75rem;
        }

        .name {
            font-size: 3rem;
            font-weight: 700;
            color: #212529;
            margin: 0 0 0.3rem 0;
        }

        .headline {
            font-size: 1.5rem;
            color: #0d6efd;
            font-weight: 600;
            margin: 0;
        }

        .contact-cell {
            width: 200px;
            text-align: right;
            color: #6c757d;
            font-size: 0.75rem;
        }

        .contact-cell p {
            margin: 0 0 0.1rem 0;
        }

        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            margin-top: 1.5rem;
        }

        .main-column {
            width: 65%;
            border-right: 1px solid #dee2e6;
            padding-right: 1rem;
            vertical-align: top;
            margin-top: 1.5rem;
        }

        h5 {
            font-size: 1.3rem !important;
        }

        .side-column {
            width: 35%;
            padding-left: 1.5rem;
            vertical-align: top;
            margin-top: 1.5rem;
        }

        .section {
            margin-bottom: 1.2rem;
        }

        .section-title {
            text-transform: uppercase;
            font-weight: 700;
            color: #6c757d;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 0.2rem;
            margin-bottom: 0.8rem;
            letter-spacing: 1px;
            font-size: 1.1rem;
        }

        .presentation {
            color: #6c757d;
            font-size: 0.85rem;
            line-height: 1.4;
        }

        .experience-item {
            margin-bottom: 1rem;
        }

        .experience-table {
            width: 100%;
            margin-bottom: 0.2rem;
        }

        .experience-table td {
            padding: 0;
        }

        .experience-title {
            text-align: left;
        }

        .experience-title strong {
            color: #212529;
            font-size: 1.1rem;
        }

        .experience-date {
            text-align: right;
        }

        .experience-date span {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .experience-company {
            color: #0d6efd;
            font-weight: 500;
            font-size: 1rem;
            margin-bottom: 0.2rem;
        }

        .experience-description {
            font-size: 0.95rem;
            color: #6c757d;
            line-height: 1.3;
        }

        .side-title {
            text-transform: uppercase;
            text-decoration: underline;
            font-weight: 700;
            color: #6c757d;
            margin-bottom: 0.8rem;
            font-size: 1rem;
        }

        .competence-item {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .competence-item strong {
            color: #212529;
        }

        .competence-niveau {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .langue-item {
            margin-bottom: 0.4rem;
            font-size: 1rem;
        }

        .langue-item strong {
            color: #212529;
        }
    </style>
</head>
<body>
    <div class="cv-doc">
        <header class="header">
            <table class="header-table">
                <tr>
                    <td class="photo-cell">
                        <img
                            src="<?= $photo ?>"
                            alt="Photo de profil"
                            class="profile-photo"
                        >
                    </td>
                    <td class="info-cell">
                        <h2 class="name">
                            <?php echo htmlspecialchars($prenom); ?>
                            <?php echo htmlspecialchars($nom); ?>
                        </h2>
                        <p class="headline"><?php echo htmlspecialchars($titre); ?></p>
                    </td>
                </tr>
            </table>
        </header>

        <table class="content-table">
            <tr>
                <td class="main-column">
                    <section class="section">
                        <h5 class="section-title">Profil</h5>
                        <p class="presentation"><?php echo nl2br(htmlspecialchars($presentation)); ?></p>
                    </section>

                    <?php if (!empty($experiences)): ?>
                    <section class="section">
                        <h5 class="section-title">Expériences</h5>
                        <div>
                            <?php foreach($experiences as $exp): ?>
                            <div class="experience-item">
                                <table class="experience-table">
                                    <tr>
                                        <td class="experience-title">
                                            <strong><?php echo htmlspecialchars($exp['poste']); ?></strong>
                                        </td>
                                        <td class="experience-date">
                                            <span><?php echo htmlspecialchars($exp['debut'] . ' - ' . $exp['fin']); ?></span>
                                        </td>
                                    </tr>
                                </table>
                                <div class="experience-company"><?php echo htmlspecialchars($exp['entreprise']); ?></div>
                                <p class="experience-description"><?php echo nl2br(htmlspecialchars($exp['description'])); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <?php if (!empty($formations)): ?>
                    <section class="section">
                        <h5 class="section-title">Formations</h5>
                        <div>
                            <?php foreach($formations as $form): ?>
                            <div class="experience-item">
                                <table class="experience-table">
                                    <tr>
                                        <td class="experience-title">
                                            <strong><?php echo htmlspecialchars($form['titre']); ?></strong>
                                        </td>
                                        <td class="experience-date">
                                            <span><?php echo htmlspecialchars($form['debut'] . ' - ' . $form['fin']); ?></span>
                                        </td>
                                    </tr>
                                </table>
                                <div class="experience-company"><?php echo htmlspecialchars($form['ecole']); ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                </td>

                <td class="side-column">
                    <section class="section">
                        <h5 class="side-title">Contact</h5>
                        <div class="contact-info fs-6 text-dark lh-base">
                            <p><strong><?php echo htmlspecialchars($email); ?></strong></p>
                            <p><strong><?php echo htmlspecialchars($telephone); ?></strong></p>
                            <p><strong><?php echo htmlspecialchars($adresse); ?></strong></p>
                        </div>
                    </section>

                    <?php if (!empty($competences)): ?>
                    <section class="section">
                        <h5 class="side-title">Compétences</h5>
                        <div>
                            <?php foreach($competences as $comp): ?>
                            <div class="competence-item">
                                <strong><?php echo htmlspecialchars($comp['nom']); ?></strong><span class="competence-niveau"> (<?php echo htmlspecialchars($comp['niveau']); ?>)</span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <?php if (!empty($langues)): ?>
                    <section class="section">
                        <h5 class="side-title">Langues</h5>
                        <div>
                            <?php foreach($langues as $langue): ?>
                            <div class="langue-item">
                                <strong><?php echo htmlspecialchars($langue['nom']); ?></strong> - 
                                <?php echo htmlspecialchars($langue['niveau']); ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>