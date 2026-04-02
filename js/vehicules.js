// Variables globales
let vehicles = [];
let currentId = 1;

// Charger les véhicules depuis l'API
async function loadVehicles() {
    try {
        const response = await fetch('api/vehicles.php');
        const data = await response.json();
        
        if (data.success) {
            vehicles = data.data;
            renderTable();
        } else {
            console.error('Erreur:', data.message);
            alert('Erreur lors du chargement: ' + data.message);
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur réseau: ' + error.message);
    }
}

// Ouvrir le formulaire
async function openForm(id = null) {
    document.getElementById("modal").style.display = "flex";
    document.getElementById("vehicleForm").reset();
    document.getElementById("vehicleId").value = id ?? "";
    document.getElementById("camionFields").style.display = "none";
    document.getElementById("conducteurField").style.display = "none";

    if (id) {
        try {
            const response = await fetch(`api/vehicles.php?id=${id}`);
            const data = await response.json();
            
            if (data.success && data.data.length > 0) {
                const veh = data.data[0];
                
                document.getElementById("vehicleId").value = veh.id;
                document.getElementById("marque").value = veh.marque;
                document.getElementById("modele").value = veh.modele;
                document.getElementById("categorie").value = veh.categorie;
                document.getElementById("plaque").value = veh.plaque;
                document.getElementById("prixJour").value = veh.prixJour;
                document.getElementById("option").value = veh.options;
                document.getElementById("typeVehicule").value = veh.type;
                document.getElementById("annee").value = veh.annee;
                document.getElementById("prixKm").value = veh.prixKm;
                document.getElementById("permis").value = veh.permis;

                if (veh.type === "Camion") {
                    document.getElementById("camionFields").style.display = "block";
                    document.getElementById("conducteurField").style.display = "block";
                    document.getElementById("conducteur").value = veh.conducteur;
                    document.getElementById("volume").value = veh.volume;
                    document.getElementById("chargeMax").value = veh.chargeMax;
                    document.getElementById("longueur").value = veh.dimensions.l;
                    document.getElementById("largeur").value = veh.dimensions.L;
                    document.getElementById("hauteur").value = veh.dimensions.h;
                }
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement du véhicule');
        }
    }
}

// Fermer le formulaire
function closeForm() {
    document.getElementById("modal").style.display = "none";
}

// Gestion du formulaire
document.getElementById("vehicleForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const formData = {
        id: document.getElementById("vehicleId").value || undefined,
        marque: document.getElementById("marque").value,
        modele: document.getElementById("modele").value,
        categorie: document.getElementById("categorie").value,
        plaque: document.getElementById("plaque").value,
        prixJour: document.getElementById("prixJour").value,
        options: document.getElementById("option").value,
        type: document.getElementById("typeVehicule").value,
        annee: document.getElementById("annee").value,
        prixKm: document.getElementById("prixKm").value,
        permis: document.getElementById("permis").value,
        volume: document.getElementById("volume").value,
        chargeMax: document.getElementById("chargeMax").value,
        dimensions: {
            l: document.getElementById("longueur").value,
            L: document.getElementById("largeur").value,
            h: document.getElementById("hauteur").value
        }
    };

    try {
        const response = await fetch('api/vehicles.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            closeForm();
            loadVehicles();
        } else {
            alert('Erreur: ' + data.message);
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur réseau: ' + error.message);
    }
});

// Supprimer un véhicule
async function deleteVehicle(id) {
    if (confirm("Supprimer ce véhicule ?")) {
        try {
            const response = await fetch(`api/vehicles.php?id=${id}`, {
                method: 'DELETE'
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                loadVehicles();
            } else {
                alert('Erreur: ' + data.message);
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur réseau: ' + error.message);
        }
    }
}

// Afficher/masquer les champs camion
function toggleCamionFields() {
    const type = document.getElementById("typeVehicule").value;
    const camionSection = document.getElementById("camionFields");
    const conducteurField = document.getElementById("conducteurField");

    if (type === "Camion") {
        camionSection.style.display = "block";
        conducteurField.style.display = "block";
    } else {
        camionSection.style.display = "none";
        conducteurField.style.display = "none";
    }
}

// Afficher le tableau
function renderTable() {
    const tbody = document.getElementById("vehicleTable");
    tbody.innerHTML = "";
    
    vehicles.forEach(v => {
        tbody.innerHTML += `
            <tr>
                <td>${v.id}</td>
                <td>${v.marque}</td>
                <td>${v.modele}</td>
                <td>${v.categorie}</td>
                <td>${v.plaque}</td>
                <td>${v.prixJour} €</td>
                <td>${v.options}</td>
                <td>${v.type}</td>
                <td>${v.conducteur || '-'}</td>
                <td>${v.annee}</td>
                <td>${v.prixKm} €/km</td>
                <td>
                    <button onclick="openForm(${v.id})">✏️</button>
                    <button onclick="deleteVehicle(${v.id})">🗑️</button>
                </td>
            </tr>
        `;
    });
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    loadVehicles();
});