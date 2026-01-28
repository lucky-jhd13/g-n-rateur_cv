<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Générateur de CV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container-fluid p-4">
    <div class="h1 text-center mb-4 fw-bold">Générateur de CV</div>
    
    <div class="row">
        <div class="col-md-5">
            <div class="card p-3 shadow-sm">
                <div class="h3 mb-3">Édition</div>
                <form action="export.php" method="POST" id="cvForm" enctype="multipart/form-data">

                    <div class="mb-3 text-center border rounded p-3 bg-white">
                      <label class="form-label fw-bold text-primary">Votre Photo</label>
                      <input type="file" name="photo" id="inputPhoto" class="form-control" accept="image/*">
                   </div> 

                    <p class="fs-5 mt-3 text-primary fw-bold">Informations Générales</p>
                    <div class="mb-2">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" id="inputNom" class="form-control" placeholder="Doe" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" id="inputPrenom" class="form-control" placeholder="John" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Titre professionnel</label>
                        <input type="text" name="titre" id="inputTitre" class="form-control" placeholder="Développeur Fullstack">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="inputEmail" class="form-control" placeholder="john@doe.com">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Téléphone</label>
                        <input type="tel" name="telephone" id="inputTel" class="form-control" placeholder="06 12 34 56 78">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Description du profil</label>
                        <textarea name="description" id="inputDescription" class="form-control" rows="3" placeholder="Présentez-vous..."></textarea>
                    </div>

                    <hr>

                    <p class="fs-5 mt-3 text-primary fw-bold">Expériences</p>
                    <div id="experiences-container"></div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addExperience()">+ Ajouter Expérience</button>

                    <p class="fs-5 mt-3 text-primary fw-bold">Formations</p>
                    <div id="formations-container"></div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addFormation()">+ Ajouter Formation</button>

                    <p class="fs-5 mt-3 text-primary fw-bold">Compétences</p>
                    <div id="competences-container"></div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addCompetence()">+ Ajouter Compétence</button>

                    <hr>
                    <button type="submit" class="btn btn-success w-100 p-3 mt-3 fw-bold">
                        📥 Exporter en PDF
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card p-0 sticky-top overflow-hidden" style="min-height: 800px; top: 20px; border-radius: 5px;">
                <div class="card-body" id="previewCV">
                    
                <div class="bg-primary text-white p-4 mb-3 d-flex align-items-center">
                   <div class="me-3">
                   <img src="" id="previewPhoto" class="rounded-circle d-none bg-white" style="width: 80px; height: 80px; object-fit: cover; border: 2px solid white;">
                </div>
    <div>
          <div class="h1 fw-bold mb-0">
           <span id="previewPrenom">John</span> <span id="previewNom">Doe</span>
          </div>
        <div id="previewTitre" class="h4">Titre Professionnel</div>
    </div>
</div>
                    
                    <div class="row p-3">
                        <div class="col-md-4 border-end">
                            <div class="h5 fw-bold text-uppercase">Contact</div>
                            <div class="mb-3">
                                <div>📧 <span id="previewEmail">email@example.com</span></div>
                                <div>📞 <span id="previewTel">06 00 00 00 00</span></div>
                            </div>
                            
                            <div class="h5 fw-bold text-uppercase mt-4">Compétences</div>
                            <div id="previewCompetences"></div>
                        </div>

                        <div class="col-md-8">
                            <div class="h5 fw-bold text-uppercase text-primary border-bottom pb-2">Profil</div>
                            <p id="previewDescription">Description du profil...</p>

                            <div class="h5 fw-bold text-uppercase text-primary border-bottom pb-2 mt-4">Expériences</div>
                            <div id="previewExperiences"></div>

                            <div class="h5 fw-bold text-uppercase text-primary border-bottom pb-2 mt-4">Formations</div>
                            <div id="previewFormations"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>