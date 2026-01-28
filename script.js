// 1. FONCTION D'INITIALISATION

document.addEventListener('DOMContentLoaded', function() {
    
    // --- NOUVEAU CODE POUR LA PHOTO ---
    const inputPhoto = document.getElementById('inputPhoto');
    const previewPhoto = document.getElementById('previewPhoto');

    if(inputPhoto && previewPhoto) {
        inputPhoto.addEventListener('change', function(event) {
            const file = event.target.files[0];
            
            if(file) {
                // On utilise FileReader pour lire l'image sans l'envoyer au serveur
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewPhoto.src = e.target.result;
                    previewPhoto.classList.remove('d-none'); // On affiche l'image
                }
                reader.readAsDataURL(file);
            } else {
                // Si l'utilisateur annule, on cache l'image
                previewPhoto.src = "";
                previewPhoto.classList.add('d-none');
            }
        });
    }
    // --- FIN NOUVEAU CODE ---

    // ... Le reste de ton code existant (fields.forEach, etc.) ...


    // On écoute les champs "statiques" (Nom, Prénom, etc.)

const fields = ['Nom', 'Prenom', 'Titre', 'Email', 'Tel', 'Description'];
    
    fields.forEach(field => {
        const input = document.getElementById('input' + field);
        const preview = document.getElementById('preview' + field);
        
        // Sécurité : on vérifie que les éléments existent avant d'ajouter l'écouteur
        if(input && preview) {
            input.addEventListener('input', function() {
                if(this.value === "") {
                    preview.textContent = ""; 
                } else {
                    preview.textContent = this.value;
                }
            });
        }
    });
});

// 2. GESTION DES EXPÉRIENCES
function addExperience() {
    const container = document.getElementById('experiences-container');
    const id = Date.now(); // ID unique

    // Note : J'ai remplacé le <h6> par une <div class="fw-bold">
    const html = `
        <div class="card p-3 mb-2 border bg-white" id="exp-form-${id}">
            <div class="d-flex justify-content-between">
                <div class="fw-bold text-primary mb-2">Nouvelle Expérience</div>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeSection('exp', ${id})">X</button>
            </div>
            <div class="row">
                <div class="col-6 mb-2">
                    <input type="text" class="form-control form-control-sm" placeholder="Poste" oninput="updateExperience(${id})" id="exp-poste-${id}" name="experiences[${id}][poste]">
                </div>
                <div class="col-6 mb-2">
                    <input type="text" class="form-control form-control-sm" placeholder="Entreprise" oninput="updateExperience(${id})" id="exp-ent-${id}" name="experiences[${id}][entreprise]">
                </div>
                <div class="col-6 mb-2">
                    <input type="date" class="form-control form-control-sm" oninput="updateExperience(${id})" id="exp-date-start-${id}" name="experiences[${id}][date_debut]">
                </div>
                <div class="col-6 mb-2">
                    <input type="date" class="form-control form-control-sm" oninput="updateExperience(${id})" id="exp-date-end-${id}" name="experiences[${id}][date_fin]">
                </div>
                <div class="col-12">
                    <textarea class="form-control form-control-sm" placeholder="Description..." oninput="updateExperience(${id})" id="exp-desc-${id}" name="experiences[${id}][description]"></textarea>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);

    // Ajout à la prévisualisation
    const previewContainer = document.getElementById('previewExperiences');
    const previewHtml = `
        <div class="mb-3" id="exp-preview-${id}">
            <div class="fw-bold" id="p-exp-poste-${id}">Poste</div>
            <div class="text-muted small">
                <span id="p-exp-ent-${id}">Entreprise</span> | 
                <span id="p-exp-date-${id}">Date</span>
            </div>
            <p class="small mt-1" id="p-exp-desc-${id}">Description du poste...</p>
        </div>
    `;
    previewContainer.insertAdjacentHTML('beforeend', previewHtml);
}

function updateExperience(id) {
    const poste = document.getElementById(`exp-poste-${id}`).value;
    const ent = document.getElementById(`exp-ent-${id}`).value;
    const desc = document.getElementById(`exp-desc-${id}`).value;
    const start = document.getElementById(`exp-date-start-${id}`).value;
    const end = document.getElementById(`exp-date-end-${id}`).value;

    document.getElementById(`p-exp-poste-${id}`).textContent = poste || "Poste";
    document.getElementById(`p-exp-ent-${id}`).textContent = ent || "Entreprise";
    document.getElementById(`p-exp-desc-${id}`).textContent = desc || "Description...";
    document.getElementById(`p-exp-date-${id}`).textContent = `${start} - ${end || "Auj."}`;
}

// 3. GESTION DES FORMATIONS
function addFormation() {
    const container = document.getElementById('formations-container');
    const id = Date.now();

    const html = `
        <div class="card p-3 mb-2 border bg-white" id="form-form-${id}">
            <div class="d-flex justify-content-between">
                <div class="fw-bold text-primary mb-2">Nouvelle Formation</div>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeSection('form', ${id})">X</button>
            </div>
            <div class="row">
                <div class="col-6 mb-2">
                    <input type="text" class="form-control form-control-sm" placeholder="Diplôme" oninput="updateFormation(${id})" id="form-dip-${id}" name="formations[${id}][diplome]">
                </div>
                <div class="col-6 mb-2">
                    <input type="text" class="form-control form-control-sm" placeholder="École" oninput="updateFormation(${id})" id="form-ecole-${id}" name="formations[${id}][ecole]">
                </div>
                <div class="col-6 mb-2">
                    <input type="date" class="form-control form-control-sm" oninput="updateFormation(${id})" id="form-date-start-${id}" name="formations[${id}][date_debut]">
                </div>
                <div class="col-6 mb-2">
                    <input type="date" class="form-control form-control-sm" oninput="updateFormation(${id})" id="form-date-end-${id}" name="formations[${id}][date_fin]">
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);

    const previewContainer = document.getElementById('previewFormations');
    const previewHtml = `
        <div class="mb-3" id="form-preview-${id}">
            <div class="fw-bold" id="p-form-dip-${id}">Diplôme</div>
            <div class="text-muted small">
                <span id="p-form-ecole-${id}">École</span> | 
                <span id="p-form-date-${id}">Date</span>
            </div>
        </div>
    `;
    previewContainer.insertAdjacentHTML('beforeend', previewHtml);
}

function updateFormation(id) {
    const diplome = document.getElementById(`form-dip-${id}`).value;
    const ecole = document.getElementById(`form-ecole-${id}`).value;
    const start = document.getElementById(`form-date-start-${id}`).value;
    const end = document.getElementById(`form-date-end-${id}`).value;

    document.getElementById(`p-form-dip-${id}`).textContent = diplome || "Diplôme";
    document.getElementById(`p-form-ecole-${id}`).textContent = ecole || "École";
    document.getElementById(`p-form-date-${id}`).textContent = `${start} - ${end || "Auj."}`;
}

// 4. GESTION DES COMPÉTENCES
function addCompetence() {
    const container = document.getElementById('competences-container');
    const id = Date.now();

    const html = `
        <div class="input-group mb-2" id="comp-form-${id}">
            <input type="text" class="form-control" placeholder="Compétence (ex: PHP)" oninput="updateCompetence(${id})" id="comp-val-${id}" name="competences[${id}][nom]">
            <button class="btn btn-outline-danger" type="button" onclick="removeSection('comp', ${id})">X</button>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);

    const previewContainer = document.getElementById('previewCompetences');
    const previewHtml = `<span class="badge bg-secondary me-1" id="comp-preview-${id}">Nouvelle Compétence</span>`;
    previewContainer.insertAdjacentHTML('beforeend', previewHtml);
}

function updateCompetence(id) {
    const val = document.getElementById(`comp-val-${id}`).value;
    document.getElementById(`comp-preview-${id}`).textContent = val || "Compétence";
}

// 5. FONCTION DE SUPPRESSION
function removeSection(type, id) {
    const formElem = document.getElementById(`${type}-form-${id}`);
    if(formElem) formElem.remove();

    const previewElem = document.getElementById(`${type}-preview-${id}`);
    if(previewElem) previewElem.remove();
}