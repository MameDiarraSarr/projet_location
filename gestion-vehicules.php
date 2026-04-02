<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Véhicules</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Gestion des Véhicules</h1>
        
        <!-- Formulaire véhicule -->
        <div class="card">
            <h2 id="form-title">Ajouter un véhicule</h2>
            <form id="vehicule-form">
                <input type="hidden" id="vehicule-id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="type">Type:</label>
                        <select id="type" required>
                            <option value="">Choisir...</option>
                            <option value="voiture">Voiture</option>
                            <option value="camion">Camion</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="categorie">Catégorie:</label>
                        <input type="text" id="categorie" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="marque">Marque:</label>
                        <input type="text" id="marque" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="modele">Modèle:</label>
                        <input type="text" id="modele" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="plaque">Plaque:</label>
                        <input type="text" id="plaque" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="prix_jour">Prix/jour (€):</label>
                        <input type="number" id="prix_jour" min="0" step="0.01" required>
                    </div>
                </div>
                
                <!-- Détails spécifiques camion -->
                <div id="camion-details" style="display:none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="charge_max">Charge max (kg):</label>
                            <input type="number" id="charge_max" min="0">
                        </div>
                        
                        <div class="form-group">
                            <label for="volume">Volume (m³):</label>
                            <input type="number" id="volume" min="0" step="0.01">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Conducteur affecté:</label>
                        <div id="conducteur-info">Aucun</div>
                        <button type="button" id="assign-btn" class="btn">Affecter un conducteur</button>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <button type="button" id="cancel-btn" class="btn" style="display:none;">Annuler</button>
                </div>
            </form>
        </div>
        
        <!-- Liste des véhicules -->
        <div class="card">
            <h2>Liste des véhicules</h2>
            <table id="vehicules-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Marque</th>
                        <th>Modèle</th>
                        <th>Plaque</th>
                        <th>Prix/jour</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- Modal affectation conducteur -->
    <div id="assign-modal" class="modal">
        <div class="modal-content">
            <h3>Affecter un conducteur</h3>
            <div id="conducteurs-list"></div>
            <button id="confirm-assign" class="btn">Confirmer</button>
        </div>
    </div>

    <script src="js/vehicules.js"></script>
</body>
</html>