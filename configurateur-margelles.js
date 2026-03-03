var nombreMargelles = 0;
let idProduit;
let selectedAlt = '';
let selectedId = '';

document.addEventListener('DOMContentLoaded', function() {
    var images = document.querySelectorAll('.variation-image-configurateur');

    images.forEach(function(image) {
        image.addEventListener('click', function() {
            var parents = document.querySelectorAll('.container-img-title-variants');
            parents.forEach(function(parent) {
                parent.style.border = '';
            });

            var parentDiv = image.closest('.container-img-title-variants');
            parentDiv.style.border = '3px solid #1b27a9';
            parentDiv.style.padding = '5px';
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Array of dimension IDs
    const dimensionIds = ['dimension30x60', 'dimension30x120'];
    
    dimensionIds.forEach(id => {
        const element = document.getElementById(id);
        if (element) { // Check if element exists before adding listener
            element.addEventListener('click', function() {
                // Hide all variation elements
                document.querySelectorAll('.product-variations.in-configurateur')
                    .forEach(el => el.style.display = 'none');

                // Show the selected variation
                const targetElement = document.getElementById(this.value);
                if (targetElement) {
                    targetElement.style.display = 'block';
                }
            });
        }
    });
});

jQuery(document).on('click', '.variation-image-configurateur', function() {
    selectedAlt = jQuery(this).attr('data-alt');
    selectedId = jQuery(this).attr('data-id');    
});

jQuery(document).ready(function($) {
  $('#calculerMargelles').on('click', function() {
    const longueur = parseFloat(document.getElementById("longueur").value);
    const largeur = parseFloat(document.getElementById("largeur").value);
    const dimensionElement = document.querySelector('input[name="dimensionMargelle"]:checked');
    const dimensionMargelle = dimensionElement?.value;
    const unitPrice = parseFloat(dimensionElement?.dataset.price || 0);
    console.log(unitPrice);

    if (!dimensionMargelle || isNaN(longueur) || isNaN(largeur) || longueur <= 0 || largeur <= 0) {
        alert("Veuillez remplir toutes les informations nécessaires (dimension, longueur et largeur).");
        return;
    }
    
    if (dimensionMargelle === "82") {
        // Formula for dimension 82 (0.6m)
        const longueurPieces = Math.ceil((longueur - 0.6) / 0.6) * 2 + 4;
        const largeurPieces = Math.ceil((largeur - 0.6) / 0.6) * 2 + 4;
        nombreMargelles = longueurPieces + largeurPieces;
        idProduit = 82;
    } else if (dimensionMargelle === "83") {
        // Formula for dimension 83 (1.2m)
        const longueurPieces = Math.ceil((longueur - 1.8) / 1.2) * 2 + 4;
        const largeurPieces = Math.ceil((largeur - 1.8) / 1.2) * 2 + 4;
        nombreMargelles = longueurPieces + largeurPieces;
        idProduit = 83;
    }

    if (isNaN(nombreMargelles) || nombreMargelles <= 0) {
        alert("Le calcul du nombre de margelles a échoué. Veuillez vérifier les dimensions de votre piscine.");
        return;
    }

    const totalPrice = unitPrice * nombreMargelles;

    document.getElementById("innerTexteResult").innerHTML = 
        "<span class=\"resultatCalculConfig\">" + nombreMargelles + "</span>" + 
        "<br> Selon nos calculs, il s'agit du nombre de margelles nécessaires pour décorer votre piscine " +
        "<br><strong>Prix total HT : " + totalPrice.toFixed(2) + "€ </strong>" +
        "<br><strong>Ça tombe bien, on les a justement en stock.</strong>";

    // document.getElementById("ajouterPanier").disabled = false;

    // Try multiple approaches to ensure visibility
    $('.coupe-angle')
        .css('display', 'block') // Force display block
        .show() // jQuery show method
        .removeClass('hidden'); // Remove any hidden class
    
    // Optional: Scroll to the newly visible div
    setTimeout(() => {
        const $target = $('#ajouterPanier');
        if ($target.length) {
            $('html, body').animate({
                scrollTop: $target.offset().top - 300
            }, 500);
        }
    }, 100);
  });
});

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-angle')) {
        e.target.parentElement.remove();
    }
});

const addAngleButton = document.querySelector('.add-angle');
const angleList = document.querySelector('.rounded-option');
if (addAngleButton) {
    addAngleButton.addEventListener('click', function () {
        // Check if we've reached the maximum number of angles
        const currentAngleRows = document.querySelectorAll('.radius-row').length;
        if (currentAngleRows >= 10) {
            alert('Vous ne pouvez pas ajouter plus de 10 angles.');
            return;
        }

        const newAngleRow = document.createElement('div');
        newAngleRow.classList.add('radius-row');
        
        const nextAngleNumber = currentAngleRows + 1;
        
        newAngleRow.innerHTML = `
            <label>Rayon Angle ${nextAngleNumber}</label>
            <input type="number" class="angle-quantity" placeholder="Ex: 15" min="1" name="rayon-angle" required> <span>Centimètres</span>
            <button class="remove-angle">X</button>
        `;
        
        angleList.appendChild(newAngleRow);
        
        // Update all angle numbers after removal
        const updateAngleNumbers = () => {
            document.querySelectorAll('.radius-row').forEach((row, index) => {
                const label = row.querySelector('label');
                label.textContent = `Rayon d'angle ${index + 1}`;
            });
        };
        
        // Add listener to remove button to update numbers when removed
        newAngleRow.querySelector('.remove-angle').addEventListener('click', updateAngleNumbers);
    });
}

jQuery(document).ready(function($) {
    $('.ajouterPanier-cls').on('click', function() {
        if (nombreMargelles <= 0) {
            alert("Veuillez calculer le nombre de margelles avant d'ajouter au panier.");
            return;
        }

        // Show loader
        $('.loader').fadeIn();

        // Get angles sortants and rentrants
        const angleSortant = document.querySelector('input[name="angle-sortant"]')?.value || 0;
        const angleRentrant = document.querySelector('input[name="angle-rentrant"]')?.value || 0;

        // Get all rayon-angle inputs
        const rayonAngles = [];
        document.querySelectorAll('input[name="rayon-angle"]').forEach(input => {
            if (input.value) {
                rayonAngles.push(input.value);
            }
        });

        const produit = {
            id: idProduit,
            quantity: nombreMargelles,
        };

        jQuery.post(margellesAjax.ajaxurl, {
            action: 'ajouter_au_panier_margelles',
            produit_id: produit.id,
            produit_quantite: produit.quantity,
            variation_id: selectedId,
            angle_sortant: angleSortant,
            angle_rentrant: angleRentrant,
            rayon_angles: rayonAngles
        })
        .done(function(response) {
            window.location.href = '/panier/';
        })
        .fail(function(xhr, status, error) {
            // Hide loader
            $('.loader').fadeOut();
            alert("Une erreur s'est produite lors de l'ajout au panier. Veuillez réessayer.");
        });
    });
});