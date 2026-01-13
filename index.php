<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Générateur de CV</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
    <main>
        <section id="form-container">

            <h1>Générateur de CV</h1>

            <form id="form-cv" action="export.php" method="POST">

            <div class="section-form">
                <h3>Informations générales</h3>

                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" id="nom" name="nom" placeholder="Votre nom">
                </div>

                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" id="prenom" name="prenom" placeholder="Votre prénom">
                </div>

                <div class="form-group">
                    <label>Titre professionnel</label>
                    <input type="text" id="headline" name="headline" placeholder="Ex: Développeur Web Fullstack">
                </div>

                <div class="form-group">
                    <label>Présentation</label>
                    <input type="text" id="presentation-form" name="presentation" placeholder="Ex: Je suis ...">
                </div>
            </div>

            <div class="section-form">
                <h3>Compétences</h3>

                <div class="input-group">
                    <input type="text" id="competences-input" placeholder="Compétence">
                </div>

                <div class="niveau-group">
                    <label><input type="radio" name="niveau" value="Débutant"> Débutant</label>
                    <label><input type="radio" name="niveau" value="Intermédiaire"> Intermédiaire</label>
                    <label><input type="radio" name="niveau" value="Expert"> Expert</label>
                </div>

                <button type="button" id="add-competence-btn">Ajouter</button>

                <div id="competences-list"></div>

            </div>

            <div class="section-form">
                <h3>Expériences professionnelles</h3>

                <div class="form-group">
                    <label>Poste</label>
                    <input type="text" id="poste-form" name="poste" placeholder="Votre poste">
                </div>

                <div class="form-group">
                    <label>Entreprise</label>
                    <input type="text" id="entreprise-form" name="entreprise" placeholder="Vos entreprises">
                </div>

                <div class="form-group">
                    <label>Date de début</label>
                    <input type="date" id="debut-form" name="debut" placeholder="xx/xx/xxxx">
                    <label>Date de fin</label>
                    <input type="date" id="fin-form" name="fin" placeholder="xx/xx/xxxx">
                </div>

                <div class="form-group">
                    <label>Description des missions</label>
                    <input type="text" id="description-form" name="description" placeholder="Description de vos missions">
                </div>
            </div>

            <div class="section-form">
                <h3>Formations</h3>

                <div class="form-group">
                    <label>Intitulé du diplôme ou de la formation</label>
                    <input type="text" id="formations-noms" name="diplomes/formations" placeholder="Vos diplômes/formations">
                </div>

                <div class="form-group">
                    <label>Établissement</label>
                    <input type="text" id="etablissement-form" name="etablissement" placeholder="Vos établissements">
                </div>

                <div class="form-group">
                    <label>Date de début</label>
                    <input type="date" id="debut-form" name="debut" placeholder="xx/xx/xxxx">
                    <label>Date de fin</label>
                    <input type="date" id="fin-form" name="fin" placeholder="xx/xx/xxxx">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <input type="text" id="description-form" name="description" placeholder="Description">
                </div>
            </div>

            <div class="actions-bar">

                <button type="button" class="btn-secondary" id="btn-save-local">Sauvegarder le brouillon</button>
    
                <button type="submit" class="btn-primary">Télécharger le CV (PDF)</button>
            </div>
            </form>
        </section>

        <section id="preview-container">
            <div id="cv-doc">

            </div>
        </section>
    </main>
</body>
</html>
