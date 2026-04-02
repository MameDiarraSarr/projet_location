<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

try {
    $pdo = getPDO();
    
    switch ($method) {
        case 'GET':
            // Récupérer tous les véhicules
            $query = "SELECT 
                v.id_vehicule as id,
                v.categorie,
                v.plaque_imma as plaque,
                v.prix_jour as prixJour,
                v.options,
                IF(v.id_camion IS NOT NULL, 'Camion', 'Voiture') as type,
                v.annee_circulation as annee,
                v.prix_par_km as prixKm,
                v.id_type_permis as permis,
                vo.marque,
                vo.modele,
                c.volume,
                c.charge_max as chargeMax,
                c.longueur,
                c.largeur,
                c.heuteur as hauteur,
                p.prenom as conducteur_prenom,
                p.nom as conducteur_nom
            FROM vehicule v
            LEFT JOIN voiture vo ON v.id_voiture = vo.id_voiture
            LEFT JOIN camion c ON v.id_camion = c.id_camion
            LEFT JOIN conduite cd ON c.id_camion = cd.id_camion
            LEFT JOIN conducteur cond ON cd.id_conducteur = cond.id_conducteur
            LEFT JOIN personne p ON cond.id_personne = p.id_personne
            ORDER BY v.id_vehicule DESC";
            
            $stmt = $pdo->query($query);
            $vehicles = $stmt->fetchAll();
            
            // Formater la réponse
            $result = array_map(function($v) {
                return [
                    'id' => $v['id'],
                    'marque' => $v['marque'],
                    'modele' => $v['modele'],
                    'categorie' => $v['categorie'],
                    'plaque' => $v['plaque'],
                    'prixJour' => $v['prixJour'],
                    'options' => $v['options'],
                    'type' => $v['type'],
                    'annee' => $v['annee'],
                    'prixKm' => $v['prixKm'],
                    'permis' => $v['permis'],
                    'volume' => $v['volume'],
                    'chargeMax' => $v['chargeMax'],
                    'dimensions' => [
                        'l' => $v['longueur'],
                        'L' => $v['largeur'],
                        'h' => $v['hauteur']
                    ],
                    'conducteur' => $v['conducteur_prenom'] ? 
                        $v['conducteur_prenom'].' '.$v['conducteur_nom'] : '-'
                ];
            }, $vehicles);
            
            echo json_encode(['success' => true, 'data' => $result]);
            break;

        case 'POST':
            // Créer ou mettre à jour un véhicule
            if (empty($input)) {
                throw new Exception('Données invalides');
            }
            
            $pdo->beginTransaction();
            
            try {
                if ($input['type'] === 'Camion') {
                    // Gestion camion
                    if (isset($input['id']) {
                        // Mise à jour
                        $stmt = $pdo->prepare("
                            UPDATE camion SET 
                                volume = ?, 
                                charge_max = ?, 
                                longueur = ?, 
                                largeur = ?, 
                                heuteur = ?
                            WHERE id_camion = (
                                SELECT id_camion FROM vehicule WHERE id_vehicule = ?
                            )
                        ");
                        $stmt->execute([
                            $input['volume'],
                            $input['chargeMax'],
                            $input['dimensions']['l'],
                            $input['dimensions']['L'],
                            $input['dimensions']['h'],
                            $input['id']
                        ]);
                    } else {
                        // Création
                        $stmt = $pdo->prepare("
                            INSERT INTO camion (volume, charge_max, longueur, largeur, heuteur)
                            VALUES (?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([
                            $input['volume'],
                            $input['chargeMax'],
                            $input['dimensions']['l'],
                            $input['dimensions']['L'],
                            $input['dimensions']['h']
                        ]);
                        $camionId = $pdo->lastInsertId();
                    }
                } else {
                    // Gestion voiture
                    if (isset($input['id'])) {
                        // Mise à jour
                        $stmt = $pdo->prepare("
                            UPDATE voiture SET 
                                marque = ?, 
                                modele = ?
                            WHERE id_voiture = (
                                SELECT id_voiture FROM vehicule WHERE id_vehicule = ?
                            )
                        ");
                        $stmt->execute([
                            $input['marque'],
                            $input['modele'],
                            $input['id']
                        ]);
                    } else {
                        // Création
                        $stmt = $pdo->prepare("
                            INSERT INTO voiture (marque, modele)
                            VALUES (?, ?)
                        ");
                        $stmt->execute([
                            $input['marque'],
                            $input['modele']
                        ]);
                        $voitureId = $pdo->lastInsertId();
                    }
                }
                
                // Gestion du véhicule principal
                if (isset($input['id'])) {
                    // Mise à jour
                    $stmt = $pdo->prepare("
                        UPDATE vehicule SET
                            categorie = ?,
                            plaque_imma = ?,
                            prix_jour = ?,
                            options = ?,
                            annee_circulation = ?,
                            prix_par_km = ?,
                            id_type_permis = ?
                        WHERE id_vehicule = ?
                    ");
                    $stmt->execute([
                        $input['categorie'],
                        $input['plaque'],
                        $input['prixJour'],
                        $input['options'],
                        $input['annee'],
                        $input['prixKm'],
                        $input['permis'],
                        $input['id']
                    ]);
                } else {
                    // Création
                    $stmt = $pdo->prepare("
                        INSERT INTO vehicule (
                            categorie, plaque_imma, prix_jour, options,
                            annee_circulation, prix_par_km, id_type_permis,
                            id_camion, id_voiture
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $input['categorie'],
                        $input['plaque'],
                        $input['prixJour'],
                        $input['options'],
                        $input['annee'],
                        $input['prixKm'],
                        $input['permis'],
                        $input['type'] === 'Camion' ? $camionId : null,
                        $input['type'] === 'Voiture' ? $voitureId : null
                    ]);
                    $vehicleId = $pdo->lastInsertId();
                }
                
                $pdo->commit();
                
                echo json_encode([
                    'success' => true,
                    'message' => isset($input['id']) ? 
                        'Véhicule mis à jour' : 'Véhicule créé',
                    'id' => $vehicleId ?? $input['id']
                ]);
            } catch (Exception $e) {
                $pdo->rollBack();
                throw $e;
            }
            break;

        case 'DELETE':
            // Supprimer un véhicule
            $id = $_GET['id'] ?? 0;
            
            if (empty($id)) {
                throw new Exception('ID manquant');
            }
            
            $pdo->beginTransaction();
            
            try {
                // Récupérer le type de véhicule
                $stmt = $pdo->prepare("
                    SELECT id_camion, id_voiture 
                    FROM vehicule 
                    WHERE id_vehicule = ?
                ");
                $stmt->execute([$id]);
                $vehicle = $stmt->fetch();
                
                if (!$vehicle) {
                    throw new Exception('Véhicule non trouvé');
                }
                
                // Supprimer le véhicule principal
                $stmt = $pdo->prepare("DELETE FROM vehicule WHERE id_vehicule = ?");
                $stmt->execute([$id]);
                
                // Supprimer le type spécifique
                if ($vehicle['id_camion']) {
                    $stmt = $pdo->prepare("DELETE FROM camion WHERE id_camion = ?");
                    $stmt->execute([$vehicle['id_camion']]);
                } else {
                    $stmt = $pdo->prepare("DELETE FROM voiture WHERE id_voiture = ?");
                    $stmt->execute([$vehicle['id_voiture']]);
                }
                
                $pdo->commit();
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Véhicule supprimé'
                ]);
            } catch (Exception $e) {
                $pdo->rollBack();
                throw $e;
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
    ]);
}