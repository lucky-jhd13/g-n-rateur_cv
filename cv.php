<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon CV</title>
    <style>
    
        body { font-family: sans-serif; color: #333; line-height: 1.5; margin: 0; padding: 0; }
        
  
        .main-table { width: 100%; border-collapse: collapse; }
        .col-left { width: 35%; background-color: #f4f4f4; vertical-align: top; padding: 20px; }
        .col-right { width: 65%; vertical-align: top; padding: 20px; }

     
        .pdf-h1 { color: #0d6efd; margin: 0 0 10px 0; font-size: 28px; text-transform: uppercase; font-weight: bold; display: block; }
        .pdf-h2 { font-size: 18px; color: #555; margin-bottom: 20px; font-weight: normal; display: block; }
        .pdf-h3 { color: #0d6efd; border-bottom: 2px solid #0d6efd; padding-bottom: 5px; margin-top: 20px; font-size: 16px; text-transform: uppercase; font-weight: bold; display: block; }
        .pdf-h4 { margin: 0; font-size: 14px; font-weight: bold; display: block; }
        
   
        p { margin: 5px 0; font-size: 12px; }
        .small { font-size: 11px; color: #666; }
        .badge { background: #0d6efd; color: white; padding: 3px 8px; border-radius: 4px; font-size: 11px; display: inline-block; margin: 2px; }
        
       
        .contact-info { margin-bottom: 20px; font-size: 12px; }
        .contact-info div { margin-bottom: 5px; }
    </style>
</head>
<body>

    <table class="main-table">
        <tr>
            <td class="col-left">
                <div class="contact-info">
                    <div class="pdf-h3">Contact</div>
                    <div><strong>Email:</strong><br> <?php echo $email; ?></div>
                    <div><strong>Téléphone:</strong><br> <?php echo $tel; ?></div>
                </div>

                <?php if(!empty($competences)): ?>
                <div class="pdf-h3">Compétences</div>
                <div>
                    <?php foreach($competences as $comp): ?>
                        <span class="badge"><?php echo $comp['nom']; ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </td>

            <td class="col-right"><td class="col-right">
    
    <table style="width:100%; margin-bottom: 20px;">
        <tr>
            <?php if($photoData): ?>
            <td style="width: 90px; vertical-align: middle;">
                <img src="<?php echo $photoData; ?>" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
            </td>
            <?php endif; ?>
            
            <td style="vertical-align: middle;">
                <div class="pdf-h1"><?php echo $nom . ' ' . $prenom; ?></div>
                <div class="pdf-h2" style="margin: 0;"><?php echo $titre; ?></div>
            </td>
        </tr>
    </table>

    <div class="pdf-h3">Profil</div>
    ```


                
                <div class="pdf-h1"><?php echo $nom . ' ' . $prenom; ?></div>
                <div class="pdf-h2"><?php echo $titre; ?></div>

                <div class="pdf-h3">Profil</div>
                <p><?php echo nl2br($description); ?></p>

                <?php if(!empty($experiences)): ?>
                <div class="pdf-h3">Expériences</div>
                <?php foreach($experiences as $exp): ?>
                    <div style="margin-bottom: 15px;">
                        <div class="pdf-h4"><?php echo $exp['poste']; ?></div>
                        <div class="small">
                            <?php echo $exp['entreprise']; ?> | 
                            <?php echo $exp['date_debut']; ?> - <?php echo $exp['date_fin'] ?: 'Présent'; ?>
                        </div>
                        <p><?php echo nl2br($exp['description']); ?></p>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>

                <?php if(!empty($formations)): ?>
                <div class="pdf-h3">Formations</div>
                <?php foreach($formations as $form): ?>
                    <div style="margin-bottom: 15px;">
                        <div class="pdf-h4"><?php echo $form['diplome']; ?></div>
                        <div class="small">
                            <?php echo $form['ecole']; ?> | 
                            <?php echo $form['date_debut']; ?> - <?php echo $form['date_fin'] ?: 'Présent'; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </td>
        </tr>
    </table>

</body>
</html>