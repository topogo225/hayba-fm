<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demande de devis</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .label { font-weight: bold; }
        .section { margin-bottom: 15px; }
    </style>
</head>
<body>

    <h2>Nouvelle demande de devis reçue</h2>

    <div class="section">
        <span class="label">Entreprise :</span> {{ $data['entreprise'] }}
    </div>

    <div class="section">
        <span class="label">Nom :</span> {{ $data['nom'] }}
    </div>

    <div class="section">
        <span class="label">Email :</span> {{ $data['email'] }}
    </div>

    <div class="section">
        <span class="label">Téléphone :</span> {{ $data['telephone'] }}
    </div>

    <div class="section">
        <span class="label">Secteur d'activité :</span> {{ $data['secteur'] }}
    </div>

    <div class="section">
        <span class="label">Offre souhaitée :</span> {{ $data['offre'] }}
    </div>

    @if(!empty($data['message']))
        <div class="section">
            <span class="label">Message complémentaire :</span><br>
            {{ $data['message'] }}
        </div>
    @endif

    <hr>
    <p>Ce message a été généré automatiquement depuis le formulaire de demande de devis.</p>
    
</body>
</html>
