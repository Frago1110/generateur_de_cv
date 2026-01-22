document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("form-cv");

  form.addEventListener(
    "submit",
    (event) => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
        form.classList.add("was-validated");
        alert(
          "Veuillez remplir tous les champs obligatoires avant de télécharger le PDF.",
        );
      }
    },
    false,
  );

  /* INFOS GÉNÉRALES */

  const champPrenom = document.querySelector("#first-name");
  const champNom = document.querySelector("#name");
  const champTitre = document.querySelector("#job-title");
  const champPresentation = document.querySelector("#presentation-form");
  const champEmail = document.querySelector("#email");
  const champTelephone = document.querySelector("#phone-number");
  const champPhoto = document.querySelector("#photo");
  const champAdresse = document.querySelector("#adress");

  const affichageNomPrenom = document.querySelector("#preview-nom-prenom");
  const affichageTitre = document.querySelector("#preview-headline");
  const affichagePresentation = document.querySelector("#preview-presentation");
  const affichageContact = document.querySelector("#preview-contact");
  const affichagePhoto = document.querySelector("#cv-doc img");

  function mettreAJourNom() {
    const prenom = champPrenom.value || "Prénom";
    const nom = champNom.value || "Nom";

    affichageNomPrenom.textContent = `${prenom} ${nom}`;
  }

  function mettreAJourContact() {
    const email = champEmail.value || "email@exemple.com";
    const tel = champTelephone.value || "06 00 00 00 00";
    const adresse = champAdresse.value || "Ville, France";
    affichageContact.innerHTML = `
      <p class="mb-0">${email}</p>
      <p class="mb-0">${tel}</p>
      <p class="mb-0">${adresse}</p>`;
  }

  champPrenom.addEventListener("input", mettreAJourNom);
  champNom.addEventListener("input", mettreAJourNom);
  champTitre.addEventListener(
    "input",
    () => (affichageTitre.textContent = champTitre.value),
  );
  champPresentation.addEventListener(
    "input",
    () => (affichagePresentation.textContent = champPresentation.value),
  );
  champEmail.addEventListener("input", mettreAJourContact);
  champTelephone.addEventListener("input", mettreAJourContact);
  champAdresse.addEventListener("input", mettreAJourContact);

  champPhoto.addEventListener("change", function () {
    const fichier = champPhoto.files[0];
    if (fichier) {
      const lecteur = new FileReader();
      lecteur.onload = (e) => (affichagePhoto.src = e.target.result);
      lecteur.readAsDataURL(fichier);
    }
  });

  /* FONCTION COMMUNE : BOUTON SUPPRIMER */

  function addDeleteButton(item, previewRef = null) {
    const btn = document.createElement("button");
    btn.type = "button";
    btn.className = "btn bg-danger btn-sm text-white mt-2 btn-delete-custom";
    btn.textContent = "Supprimer";
    btn.style.transition = "transform 0.2s ease-in-out";

    btn.addEventListener("mouseenter", () => {
      btn.style.transform = "scale(1.1)";
    });

    btn.addEventListener("mouseleave", () => {
      btn.style.transform = "scale(1)";
    });
    btn.addEventListener("click", () => {
      if (previewRef) previewRef.remove();
      item.remove();
    });
    item.appendChild(btn);
  }

  /* COMPÉTENCES */

  const addSkillBtn = document.getElementById("add-skill-btn");
  const skillsList = document.getElementById("skills-list");
  const previewSkills = document.getElementById("preview-competences");
  let skillIndex = 0;

  function setupSkillPreviewSync(item) {
    const nameInput = item.querySelector(".skill-name");
    const radios = item.querySelectorAll(".skill-level");
    const skillDisplay = document.createElement("div");
    skillDisplay.className = "mb-2 text-dark";

    item.previewRef = skillDisplay;

    const update = () => {
      const placeholder = previewSkills.querySelector(".skill-placeholder");

      if (nameInput.value.trim() !== "") {
        if (placeholder) placeholder.remove();
        if (!skillDisplay.parentNode) previewSkills.appendChild(skillDisplay);

        const level = [...radios].find((r) => r.checked)?.value || "";
        skillDisplay.innerHTML = `<strong>${nameInput.value}</strong>${
          level ? ` (${level})` : ""
        }`;
      } else {
        if (skillDisplay.parentNode) skillDisplay.remove();

        if (
          previewSkills.querySelectorAll("div").length === 0 &&
          !placeholder
        ) {
          previewSkills.innerHTML =
            '<span class="text-dark skill-placeholder">Vos compétences</span>';
        }
      }
    };
    nameInput.addEventListener("input", update);
    radios.forEach((r) => r.addEventListener("change", update));
    update();
  }

  addSkillBtn.addEventListener("click", () => {
    const newItem = skillsList.querySelector(".skill-item").cloneNode(true);
    skillIndex++;
    newItem.querySelector(".skill-name").value = "";
    newItem.querySelectorAll(".skill-level").forEach((r) => {
      r.checked = false;
      r.name = `skill_level_${skillIndex}`;
    });
    setupSkillPreviewSync(newItem);
    addDeleteButton(newItem, newItem.previewRef);
    skillsList.appendChild(newItem);
  });

  /* LANGUES */
  const addLanguageBtn = document.getElementById("add-language-btn");
  const languageList = document.getElementById("language-list");
  const previewLanguages = document.getElementById("preview-languages");

  function setupPreviewSync(item) {
    const nameInput = item.querySelector(".language-name");
    const levelInput = item.querySelector(".language-level");
    const li = document.createElement("li");
    item.previewRef = li;

    const update = () => {
      const placeholder = previewLanguages.querySelector(".text-muted");

      if (nameInput.value.trim() !== "" || levelInput.value.trim() !== "") {
        if (placeholder) placeholder.remove();
        if (!li.parentNode) previewLanguages.appendChild(li);

        li.innerHTML = `<strong>${nameInput.value}</strong>${
          levelInput.value ? ` : ${levelInput.value}` : ""
        }`;
      } else {
        if (li.parentNode) li.remove();

        if (previewLanguages.children.length === 0 && !placeholder) {
          previewLanguages.innerHTML =
            '<p class="text-muted">Vos langues apparaîtront ici</p>';
        }
      }
    };
    nameInput.addEventListener("input", update);
    levelInput.addEventListener("input", update);
    update();
  }

  addLanguageBtn.addEventListener("click", () => {
    const newItem = languageList
      .querySelector(".language-item")
      .cloneNode(true);
    newItem.querySelectorAll("input").forEach((i) => (i.value = ""));
    setupPreviewSync(newItem);
    addDeleteButton(newItem, newItem.previewRef);
    languageList.appendChild(newItem);
  });

  /* EXPÉRIENCES */

  const addExperienceBtn = document.getElementById("add-experience");
  const experienceList = document.getElementById("experience-list");
  const previewExp = document.getElementById("preview-experiences");

  function setupExpSync(item) {
    const div = document.createElement("div");
    div.className = "mb-3";
    previewExp.appendChild(div);
    item.previewRef = div;

    const update = () => {
      const poste = item.querySelector('[name="exp_poste[]"]').value || "Poste";
      const boite =
        item.querySelector('[name="exp_entreprise[]"]').value || "Entreprise";
      const debut = item.querySelector('[name="exp_debut[]"]').value || "Début";
      const fin = item.querySelector('[name="exp_fin[]"]').value || "Fin";
      const desc = item.querySelector('[name="exp_description[]"]').value || "";

      div.innerHTML = `
        <table class="table table-borderless mb-1">
          <tr>
            <td class="p-0"><strong>${poste}</strong></td>
            <td class="p-0 text-end"><span class="text-muted small">${debut} - ${fin}</span></td>
          </tr>
        </table>
        <div class="text-primary fw-medium">${boite}</div>
        <p class="small text-muted">${desc}</p>`;
    };
    item
      .querySelectorAll("input, textarea")
      .forEach((i) => i.addEventListener("input", update));
    update();
  }

  addExperienceBtn.addEventListener("click", () => {
    const newItem = experienceList
      .querySelector(".experience-item")
      .cloneNode(true);
    newItem.querySelectorAll("input, textarea").forEach((i) => (i.value = ""));
    setupExpSync(newItem);
    addDeleteButton(newItem, newItem.previewRef);
    experienceList.appendChild(newItem);
  });

  /* FORMATIONS */

  const addFormationBtn = document.getElementById("add-formation");
  const formationList = document.getElementById("formation-list");
  const previewForm = document.getElementById("preview-formations");

  function setupFormationSync(item) {
    const div = document.createElement("div");
    div.className = "mb-3";
    previewForm.appendChild(div);
    item.previewRef = div;

    const update = () => {
      const diplome =
        item.querySelector('[name="form_titre[]"]').value || "Diplôme";
      const ecole =
        item.querySelector('[name="form_ecole[]"]').value || "Établissement";
      const debut =
        item.querySelector('[name="form_debut[]"]').value || "Début";
      const fin = item.querySelector('[name="form_fin[]"]').value || "Fin";

      div.innerHTML = `
        <div class="d-flex justify-content-between">
          <strong>${diplome}</strong>
          <span class="text-muted small">${debut} - ${fin}</span>
        </div>
        <div class="text-muted small">${ecole}</div>`;
    };
    item
      .querySelectorAll("input")
      .forEach((i) => i.addEventListener("input", update));
    update();
  }

  addFormationBtn.addEventListener("click", () => {
    const newItem = formationList
      .querySelector(".formation-item")
      .cloneNode(true);
    newItem.querySelectorAll("input").forEach((i) => (i.value = ""));
    setupFormationSync(newItem);
    addDeleteButton(newItem, newItem.previewRef);
    formationList.appendChild(newItem);
  });

  /* INITIALISATION GLOBALE */
  previewExp.innerHTML = "";
  previewForm.innerHTML = "";

  document.querySelectorAll(".skill-item").forEach(setupSkillPreviewSync);
  document.querySelectorAll(".language-item").forEach(setupPreviewSync);
  document.querySelectorAll(".experience-item").forEach(setupExpSync);
  document.querySelectorAll(".formation-item").forEach(setupFormationSync);

  mettreAJourContact();
  mettreAJourNom();
});
