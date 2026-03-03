<?php
/**
 * Plugin Name: Configurateur Margelles
 * Description: Plugin personnalisé pour calculer le nombre de margelles nécessaires et gérer les prix.
 * Version: 1.0
 * Author: SDI
 */

// Assurez-vous que le fichier est appelé via WordPress et non directement
if (!defined('ABSPATH')) {
    exit;
}

// Inclure les scripts front-end (CSS et JS)
function configurateur_margelles_enqueue_scripts() {
    wp_enqueue_script('configurateur-margelles-script', plugin_dir_url(__FILE__) . 'configurateur-margelles.js', array('jquery'), '1.4', true);
    wp_localize_script('configurateur-margelles-script', 'margellesAjax', array('ajaxurl' => admin_url('admin-ajax.php')));
    // Ajout de styles pour les boutons radio
    echo '<style>
    /* Styles pour les options carrées */
    .dimension-margelle-options label {
        display: inline-block;
        margin-right: 20px;
        cursor: pointer;
        padding: 5px;
    }

    .dimension-margelle-options img {
        background:#F7F8FC;
        border-radius: 10px !important; /* coins arrondis */
        width: 260px;
        height: 250px;
        margin-top: 15px !important;
    }
    .dimension-margelle-options input[type="radio"]:checked + img {
        border: 3px solid #1B27A9; /* bordure visible lorsque sélectionné */
    }
    

    /* Styles pour les options circulaires */
    .color-options .color-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 120px;
        text-align: center;
        cursor: pointer;
    }

    .color-options .color-label img {
        width: 100px;
        height: 100px;

    }

	.rounded-option{
		display:grid;
	}
	.rounded-option button{
		order:100;
	}
    /* Effet actif sur image circulaire sélectionnée */
    .color-options input[type="radio"]:checked + img {
        border-color: #1B27A9;
        border-radius: 50%;
    }

    /* Container pour les options circulaires */
    .color-options .color-options {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }
    #form-margelles h2{
        font-size: 22px !important;
    }
    #form-margelles h2, p{
        color: #1B27A9;
    }
    .title-1-configurateur{
        font-weight:700;
    }
    .label-configurateur{
        display:block;
        margin-bottom: 50px;
    }
    .les-margelle{
        margin-bottom:100px !important;
    }
    .in-configurateur{
        padding:20px 0;
    }
    .in-configurateur > ul{
           justify-content: space-around;
    }
    .in-configurateur > ul > li{
        width:20%;
        margin-bottom:25px;
    }
    .in-configurateur > ul > li > .container-img-title-variants{
        width:100%;
        margin-bottom:15px;
        border-radius:50%;
        overflow : hidden;
        height:110px;
        position:relative;
    }
    .variation-image-configurateur{
        width: 100%;
        height:100%;
        border-radius: 50%;
        object-fit: cover;
        transform: scale(3);
        cursor:pointer;
    }
    .dimensions-projet-config{
        padding-bottom:75px;
    }
    .dimensions-projet-config > .elementor-widget-container,#imagesVariantes > .elementor-widget-container{
        margin-bottom:75px;
    }
    .dimenssions-config{
        display:flex;
        align-items:center;
        font-weight:700;
        justfy-content:space-between;
        color:#0051A1;
        margin-bottom:10px;
    }
    .dimenssions-config > input[type="number"]{
        width:300px;
        max-width:100%;
        margin:0 15px;
        border:1px solid #e3e3e3;
        border-radius: 15px;
    }
    .dimenssions-config > label{
        display:block;
        width:80px
    }
    #calculerMargelles{
        background-color: #1b27a9 !important;
        padding: 10px 25px !important;
        display: inline-block;
        width: auto !important;
        border-radius: 34px !important;
        margin-bottom:50px;
    }
        #resultatMargelles{

            background-color:#01d5ea !important;
            padding: 50px;
        }
        #innerTexteResult{
            font-size: 16px;
            font-weight:400;
        }
        .resultatCalculConfig{
            font-weight: 800;
            font-size:100px;
        }
        #configurateurMargelles{
            background:transparent !important;
        }
        #ajouterPanier{
            background-color: #1b27a9 !important;
            padding: 10px 25px !important;
            display: inline-block;
            width: auto !important;
            border-radius: 34px !important;
            margin-bottom: 50px;
        }
        .name-variantes-colors{
           text-align:center;
           display:block;
            color:#1b27a9;
        }
         /* position ancre btn */
         .fixed{
            position: fixed;
            top:50%;
            transform: translateY(-50%);
            left: 50px;
            width:250px;
            height:200px;
            z-index:9;
        } 
        .fixed > a{
            display: block;
            border:1px solid #e3e3e3;
            padding:5px 10px;
            border-radius:10px;
            color:#1b27a9;
            margin-bottom:5px;
            transition:0.3s;
        }
        .fixed > a:hover{
            background-color: #55D3F7;
        }
        html {
            scroll-behavior: smooth;
        }
        .dimension-options label{
            border:none !important;
        }
        .br{
            display:none;
        }
        .elementor-menu-toggle{
                padding: 5px !important;
            }
            .elementor-menu-toggle .e-font-icon-svg{
                width:30px !important;
                height:30px !important;
            }
        /* responsive position ancre btn */
        @media (max-width: 800px) {
            .fixed > a span {
                font-size: 0;
            }
            .fixed > a {
                display : inline-block;
            }
            .fixed{
                flex-wrap: wrap;
                width: 50px;
                height: auto;
            }
            .in-configurateur > ul > li{
                width: 33.33%;
            }
            .in-configurateur > ul > li > .container-img-title-variants{
                height: 130px;
            }
        }
        @media (max-width: 720px){
            #calculerMargelles{
                font-size:14px !important;
            }
            .br{
                display:block;
            }
            .elementor-1035 .elementor-element.elementor-element-ad371e1 .elementor-heading-title{
                font-size:26px !important;
            }
        
            .in-configurateur > ul > li {
                width: 50%;
            }
            .dimenssions-config{
                display:block;
                margin-bottom:15px;
            }
            .dimenssions-config > input[type="number"]{
                margin:15px 0 0; 
            }
            
            
        }
        @media (max-width: 600px){
            .fixed{
                display:none;
            }
        }
        @media (max-width: 480px){
            .elementor-1035 .elementor-element.elementor-element-1096f33 > .elementor-element.elementor-element-36a1239{
                width:100%;
            }
            .in-configurateur > ul > li > .container-img-title-variants{
                height:auto;
            }
        }

        /* Styles Angle */


        .container {
        max-width: 100%;
        margin: 40px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        padding: 30px;
        color: #1b27a9;
        }

        h2 {
        font-size: 18px;
        color: #323C9D;
        margin-bottom: 25px;
        }
		.coupe-angle h2{
			margin-bottom:75px;
		}

        /* Flexbox pour aligner les lignes */
        .option-row, .radius-row {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap; /* Permet de revenir à la ligne si nécessaire */
        justify-content: space-between;
        position: relative;
        }

        label {
        font-size: 16px;
        color: #1b27a9;
        flex: 2;
        margin-bottom: 10px; 
        }

        .coupe-angle input[type="number"] {
        flex: 1;
        max-width: 100px;
        padding: 8px;
        border: 1px solid #C4C4C4;
        border-radius: 6px;
        font-size: 14px;
        text-align: center;
        margin-left: 10px;
        margin-bottom: 10px; 
        }

        .coupe-angle button {
        background-color: #1b27a9;
        color: #fff;
        border: none;
        padding: 10px 16px;
        font-size: 14px;
        border-radius: 25px;
        cursor: pointer;
        margin-left: 10px;
        margin-bottom: 10px; /* Ajout pour espacement vertical */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .coupe-angle button:hover {
        background-color: #1b27a9;
        }

        button.remove-angle {
        background-color: #1b27a9;
        padding: 6px 12px;
        position: absolute;
        top: 1px;
        right: -7px;
        }

        button.remove-angle:hover {
        background-color: #1b27a9;
        }

        button.add-angle {
            margin-top: 10px;
            background-color: #f7f7f7;
            width: 100%;
            color: #1b27a9;
            padding: 10px 16px;
        }

        button.add-angle:hover {
        background-color: #1b27a9;
        color: #fff;
        }

        button.main-button {
        display: block;
        width: 100%;
        margin-top: 5px;
        padding: 14px 0;
        font-size: 16px;
        font-weight: bold;
        background-color: #1b27a9;
        border-radius: 25px;
        }

        button.main-button:hover {
        background-color: #1b27a9;
        }
        .radius-row > *{
            display: block;
            margin-bottom: 0px !important;
        }
        .radius-row > label{
            width: 25%;
			flex:0.5;
        }
        .radius-row > input{
            max-width: 100% !important;
        }
        .radius-row > span{
            width: 25%;
            font-weight: 700;
            padding-left: 5px;
        }
        .rounded-option{
            margin-top: 100px;
        }.option-angle-cust{
			display:inline-block;
			background:#f7f7f7;
			border-radius:25px;
			padding:5px 10px;
		}
		
        /* Responsive Design */
        @media (max-width: 768px) {
        .container {
            padding: 20px;
        }

        h2 {
            font-size: 16px;
        }

        label {
            flex: 100%; /* Étend sur toute la largeur */
        }

        .coupe-angle input[type="number"] {
            flex: 100%;
            max-width: 100%; 
            margin-left: 0;
        }

        .coupe-angle button {
            flex: 100%;
            width: 100%;
            margin-left: 0;
            text-align: center;
        }
        }

        @media (max-width: 480px) {
        h2 {
            font-size: 14px;
            text-align: center; /* Centre le titre */
        }

        .option-row, .radius-row {
            flex-direction: column; /* Aligne verticalement */
            align-items: flex-start; /* Alignement à gauche */
        }

        button.add-angle {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }

        button.main-button {
            font-size: 14px;
        }
		
        
    }
    
    /* Hide steps 2-4 by default */
    #imagesVariantes,
    .dimensions-projet-config,
    #resultatMargelles,
    #calculerMargelles {
        display: none;
    }
    
    /* When steps become visible */
    .step-visible {
        display: block !important;
    }
    
    .loader {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.8);
        z-index: 9999;
    }

    .loader-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }

    .loader-spinner {
        border: 5px solid #f3f3f3;
        border-radius: 50%;
        border-top: 5px solid #1b27a9;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 0 auto 10px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    </style>';
}
add_action('wp_enqueue_scripts', 'configurateur_margelles_enqueue_scripts');

// Ajouter un menu dans le back-office
function configurateur_margelles_menu() {
    add_menu_page(
        'Configurateur Margelles',  // Titre de la page
        'Margelles Config',         // Texte du menu
        'manage_options',           // Capacité nécessaire
        'configurateur-margelles',  // Slug de la page
        'configurateur_margelles_options_page',  // Fonction qui affiche la page
        'dashicons-admin-generic',  // Icône du menu
        100                         // Position du menu
    );
}
add_action('admin_menu', 'configurateur_margelles_menu');

// Afficher la page d'options pour définir les prix
function configurateur_margelles_options_page() {
    // Vérifier si le formulaire a été soumis et enregistrer les options
    if (isset($_POST['submit'])) {
        update_option('prix_margelle_30x60', sanitize_text_field($_POST['prix_margelle_30x60']));
        update_option('prix_margelle_30x120', sanitize_text_field($_POST['prix_margelle_30x120']));
        echo '<div class="updated"><p>Les prix ont été mis à jour.</p></div>';
    }

    // Récupérer les valeurs actuelles des prix
    $prix_30x60 = get_option('prix_margelle_30x60', 10); // Par défaut à 10 si non défini
    $prix_30x120 = get_option('prix_margelle_30x120', 15); // Par défaut à 15 si non défini

    // Formulaire pour ajuster les prix
    ?>
    <div class="wrap">
        <h1>Options du Configurateur Margelles</h1>
        <form method="POST">
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Prix margelle 30x60</th>
                    <td><input type="text" name="prix_margelle_30x60" value="<?php echo esc_attr($prix_30x60); ?>" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Prix margelle 30x120 (Effet Bois)</th>
                    <td><input type="text" name="prix_margelle_30x120" value="<?php echo esc_attr($prix_30x120); ?>" /></td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// Shortcode pour afficher le formulaire de calcul
function afficher_formulaire_margelles() {
    ob_start(); 
    
    // La requête WP_Query pour récupérer les produits (non les variations)
    $args = array(
        'post_type' => 'product', // Cible les produits (pas les variations)
        'posts_per_page' => -1, // Récupérer tous les produits
        'post_status' => 'publish', // Seulement les produits publiés
    );
    
    // Lancer la requête pour récupérer les produits
    $product_query = new WP_Query($args);
    
    // Affichage du formulaire
    ?>
	<div class="fixed">
        <a href="#taille" class="button ">
            <div class="buttonDiv bg-b-blue">
                <strong>1- <span>Dimensions des margelles</span> </strong>
            </div>
        </a>
        <a href="#couleurs" class="button">
            <div class="buttonDiv bg-b-orange">
                <strong>2 - <span>Choix des couleurs</span> </strong>
            </div>
        </a>
        <a href="#projet" class="button">
            <div class="buttonDiv bg-b-purple">
                <strong>3 - <span>Dimensions du projet</span></strong>
            </div>
        </a>
    </div>
    <form id="configurateurMargelles">
        <!-- Section de choix des dimensions -->
        <!-- Step 1 -->
        <div class="elementor-widget-container" id="taille">
            <p class="title-1-configurateur">1 - Configurer vos margelles en quelques clics</p>
    	</div>
        <label for="dimension30x60" class="label-configurateur">Choisissez la taille idéale pour vos margelles parmi nos options disponibles.</label>
        <div class="dimension-options les-margelle" >
            <?php
                $product_id = 82;
                $product = wc_get_product($product_id);            
            ?>
            <input type="radio" id="dimension30x60" name="dimensionMargelle" value="82" 
            data-price="<?php echo esc_attr($product ? $product->get_price() : '0'); ?>" required>    
            <label for="dimension30x60" >
                MARGELLES 30x60 cm
                <?php                    
                    // Vérifier si le produit existe
                    if ($product) {
                        // Obtenir l'URL de l'image du produit
                        $image_url = wp_get_attachment_url($product->get_image_id());

                        // Afficher l'image
                        if ($image_url) {
                            echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($product->get_name()) . '" style="margin-top:25px;display:block;"/>';
                        } else {
                            echo 'Aucune image disponible pour ce produit.';
                        }
                    } else {
                        echo 'Produit introuvable.';
                    }
                ?>
            </label>
            
            <br>
            <?php
                $product_id = 83;
                $product = wc_get_product($product_id);            
            ?>
            <input type="radio" id="dimension30x120" name="dimensionMargelle" value="83" 
            data-price="<?php echo esc_attr($product ? $product->get_price() : '0'); ?>" required>            
            <label for="dimension30x120">
                MARGELLES 30x120 cm (Effet Bois)
                <?php                    
                    // Vérifier si le produit existe
                    if ($product) {
                        // Obtenir l'URL de l'image du produit
                        $image_url = wp_get_attachment_url($product->get_image_id());

                        // Afficher l'image
                        if ($image_url) {
                            echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($product->get_name()) . '" style="margin-top:25px;display:block;"/>';
                        } else {
                            echo 'Aucune image disponible pour ce produit.';
                        }
                    } else {
                        echo 'Produit introuvable.';
                    }
                ?>
            </label>            
        </div>

        

        <!-- Step 2 -->
        <div id="imagesVariantes">
            <div class="elementor-widget-container" id="couleurs">
                <p class="title-1-configurateur">2 - Choix des couleurs</p>
                <p>Sélectionnez la couleur qui correspond le mieux à votre style et à l'ambiance que vous souhaitez créer autour de votre piscine.</p>
            </div>
            <?php
            // Vérifier si des produits ont été trouvés
            if ($product_query->have_posts()) :
                while ($product_query->have_posts()) : $product_query->the_post();
                    global $product;
                    if ($product->is_type('variable')) {
                        $variations = $product->get_available_variations();
                        
                        // Ajouter l'ID du produit dans l'ID du ul
                        echo '<div id="' . esc_attr($product->get_id()) . '" class="product-variations in-configurateur">';
                        echo '<ul style="list-style: none; padding: 0; display: flex; flex-wrap: wrap;">';
                        
                        foreach ($variations as $variation) {
                            $variation_obj = new WC_Product_Variation($variation['variation_id']);
                            $image_id = $variation_obj->get_image_id();
                            $image_url = wp_get_attachment_url($image_id);
                            
                            // Récupérer le nom de la variation (la valeur de l'attribut)
                            $variation_name = '';
                            foreach ($variation['attributes'] as $attribute_name => $attribute_value) {
                                $variation_name = $attribute_value; // Utiliser la valeur de l'attribut comme nom de la variation
                            }
                            
                            echo '<li style="margin-right: 10px; position:relative;">';
                            echo '<div class="container-img-title-variants">';
                            echo '<img src="' . esc_url($image_url) . '" data-id="' . esc_attr($variation['variation_id']) . '" class="variation-image-configurateur" data-alt="' . str_replace('-', ' ', esc_attr($variation_name)) . '" />';
                            echo '</div>';
                            echo '<span class="name-variantes-colors">' . str_replace('-', ' ', esc_attr($variation_name)) . '</span>';
                            echo '</li>';
                        }
                        
                        echo '</ul>';
                        echo '</div>';
                    }
                endwhile;
            else :
                echo 'Aucun produit trouvé.';
            endif;
            wp_reset_postdata();
            ?>
        </div>

        

        <!-- step 3 -->
        <div class="dimensions-projet-config">

            <div class="elementor-widget-container" id="projet">
                <p class="title-1-configurateur">3 - Dimensions du projet</p>
                <p>Indiquez simplement la dimension de votre piscine (longueur et largeur), et laissez notre générateur faire le reste. Obtenez le nombre exact de margelles nécessaires pour votre projet.</p>
            </div>

            <!-- Section pour entrer la longueur de la piscine -->
            <div class="dimenssions-config">
                <label for="longueur">Longueur</label>
                <input type="number" id="longueur" name="longueur" placeholder="EX : 5" required>
                <span>mètres</span>
            </div>

            <!-- Section pour entrer la largeur de la piscine -->
            <div class="dimenssions-config">
                <label for="largeur">Largeur</label>
                <input type="number" id="largeur" name="largeur" placeholder="EX : 2,5" required>
                <span>mètres</span>
            </div>

        </div>
        

        <br>
        
        <!-- step 3 -->
        <!-- Bouton pour déclencher le calcul -->
        <button type="button" id="calculerMargelles">Calculer le nombre <br class="br"> de margelles nécessaires</button>
        <br>
        

        <!-- step 4 -->
        <!-- Section pour afficher le résultat -->
        <div id="resultatMargelles">
            <p id="innerTexteResult"></p>
            <!-- Bouton pour ajouter au panier -->
            <!-- <button type="button" id="ajouterPanier" class="ajouterPanier-cls" disabled style="margin:15px auto;display:block;cursor:pointer;background:#0051A1 !important;color:#fff;border:none;padding: 14px;width: 100%;">Ajouter au panier</button> -->
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Step 1 -> Step 2: Show color options when dimension is selected
                const dimensionLabels = document.querySelectorAll('.dimension-options label');
                const step2 = document.querySelector('#imagesVariantes');
                
                dimensionLabels.forEach(label => {
                    label.addEventListener('click', function() {
                        step2.classList.add('step-visible');
                    });
                });

                // Step 2 -> Step 3: Show dimensions form when a color variation is selected
                const productVariations = document.querySelectorAll('.variation-image-configurateur');
                const step3Container = document.querySelector('.dimensions-projet-config');
                const step3Button = document.querySelector('#calculerMargelles');
                
                productVariations.forEach(variation => {
                    variation.addEventListener('click', function() {
                        step3Container.classList.add('step-visible');
                        step3Button.classList.add('step-visible');
                    });
                });

                // Step 3 -> Step 4: Show results when calculate button is clicked
                const calculateButton = document.querySelector('#calculerMargelles');
                const step4 = document.querySelector('#resultatMargelles');
                
                calculateButton.addEventListener('click', function() {
                    // Your existing calculation logic here
                    step4.classList.add('step-visible');
                });
            });
        </script>
    </form>

	<div class="container coupe-angle" style="display: none;">
        <h2><span class='option-angle-cust'> Option</span> 4. Découpe d'angle</h2>
        <div class="angle-option">
            <div class="option-row">
                <div class="item-option-row">
                    <label>Coupe d'angle sortant à 45°</label><br>
                    <span>20€ HT / angle</span>
                </div>
                <input type="number" class="angle-quantity" placeholder="Ex: 4" min="1" name="angle-sortant" required>
                <!-- <button data-product="1824" class="ajouterPanier-cls">Ajouter au panier</button> -->
            </div>
            <div class="option-row">
                <div class="item-option-row">
                    <label>Coupe d'angle rentrant à 45°</label><br>
                    <span>20€ HT / angle</span>
                </div>
                <input type="number" class="angle-quantity" placeholder="Ex: 4" min="1" name="angle-rentrant" required>
                <!-- <button data-product="1827" class="ajouterPanier-cls">Ajouter au panier</button> -->
            </div>
        </div>
        <div class="rounded-option">
        <p>Vous avez une piscine à coque ou des bords arrondis ? <br><strong>84€ HT / angle</strong></p>
        <div class="radius-row">
            <label>Rayon Angle 1</label>
            <input type="number" class="angle-quantity" placeholder="Ex: 15" min="1" name="rayon-angle" required> <span>Centimètres</span>
        </div>
            <button class="add-angle">Ajouter un angle</button>
            <button data-product="1829" class="ajouterPanier-cls main-button">Ajouter au panier</button>      
        </div>    
    </div>

    <div class="loader">
        <div class="loader-content">
            <div class="loader-spinner"></div>
            <p>Ajout au panier en cours...</p>
        </div>
    </div>

    <?php
    
    return ob_get_clean(); // Retourner le contenu tamponné
}

add_action('wp_ajax_add_angle_sortant', 'add_angle_sortant_handler');
add_action('wp_ajax_nopriv_add_angle_sortant', 'add_angle_sortant_handler');


function add_angle_sortant() {
    if ( isset($_POST['produit_id']) && isset($_POST['produit_quantite']) ) {
        $produit_id = intval($_POST['produit_id']);
        $quantite = intval($_POST['produit_quantite']);

        // Vérification des paramètres reçus
        error_log("ID produit : " . $produit_id);
        error_log("Quantité : " . $quantite);

        // Vérifier si le produit existe
        $produit = wc_get_product($produit_id);
        if ( !$produit || !$produit->is_in_stock() ) {
            wp_send_json_error(array('message' => 'Produit non disponible ou ID invalide.'));
            wp_die();
        }

        // Ajouter au panier avec les variations (si applicables)
        $variation_data = array();  // Aucun attribut supplémentaire dans cet exemple
        $result = WC()->cart->add_to_cart($produit_id, $quantite, 0, $variation_data);

        // Vérification de l'ajout
        if ($result) {
            wp_send_json_success(array('message' => 'Produit ajouté au panier.'));
        } else {
            wp_send_json_error(array('message' => 'Erreur lors de l\'ajout au panier.'));
        }
    } else {
        wp_send_json_error(array('message' => 'Paramètres manquants.'));
    }

    wp_die();  // Terminer la requête AJAX
}
add_action('wp_ajax_add_angle_sortant', 'add_angle_sortant');
add_action('wp_ajax_nopriv_add_angle_sortant', 'add_angle_sortant');





// Shortcode pour afficher le formulaire
add_shortcode('configurateur_margelles', 'afficher_formulaire_margelles');


function apply_custom_price_ht($cart_object) {
    foreach ($cart_object->get_cart() as $cart_item) {
        if (isset($cart_item['custom_price_ht'])) {
            $cart_item['data']->set_price($cart_item['custom_price_ht']);
        }
    }
}
add_action('woocommerce_before_calculate_totals', 'apply_custom_price_ht');


// Traitement AJAX pour ajouter au panier
function ajouter_au_panier_margelles() {    
    // echo '<pre>';
    // print_r($_POST);
    // echo '</pre>';
    // die();

    $produit_id = intval($_POST['produit_id']); 
    $quantite = intval($_POST['produit_quantite']);    
    $variation_alt = sanitize_text_field($_POST['variation_alt']);
    $variation_id = intval($_POST['variation_id']);
    $angle_sortant = isset($_POST['angle_sortant']) ? intval($_POST['angle_sortant']) : 0;
    $angle_rentrant = isset($_POST['angle_rentrant']) ? intval($_POST['angle_rentrant']) : 0;
    $rayon_angles = isset($_POST['rayon_angles']) ? array_map('intval', $_POST['rayon_angles']) : array();    

    // 1 - insert margelle first    
    $result = WC()->cart->add_to_cart($produit_id, $quantite, $variation_id, array(), []);    

    // 2 - insert angle sortant :  fixed id of 1824    
    $result = WC()->cart->add_to_cart(1824, $angle_sortant, 0, array(), []);

    // 3 - insert angle rentrant :  fixed id of 1827
    $result = WC()->cart->add_to_cart(1827, $angle_rentrant, 0, array(), []);

    // 4 - insert rayon angles : fixed id of 1829
    $grouped_rayons = array_count_values($rayon_angles); // Group and count identical values
    foreach ($grouped_rayons as $rayon => $quantity) {
        $cart_item_data = array(
            'custom_length' => $rayon
        );
        $result = WC()->cart->add_to_cart(1829, $quantity, 0, array(), $cart_item_data);
    }

    if ($result) {
        wp_send_json_success(array(
            'message' => 'Produit ajouté au panier !',
            'cart_item_key' => $result
        ));
    } else {
        wp_send_json_error(array(
            'message' => 'Erreur lors de l\'ajout au panier.',
            'last_error' => wc_get_notices()
        ));
    }

    wp_die();
}


		




add_action('wp_ajax_ajouter_au_panier_margelles', 'ajouter_au_panier_margelles');
add_action('wp_ajax_nopriv_ajouter_au_panier_margelles', 'ajouter_au_panier_margelles');


// Fonction pour ajouter une page de réglage dans le menu WordPress
function configurateur_margelles_frais_port_menu() {
    add_menu_page(
        'Frais de port par département',  // Titre de la page
        'Frais de port',                 // Texte du menu
        'manage_options',                // Capacité nécessaire
        'configurateur-frais-port',      // Slug de la page
        'configurateur_margelles_frais_port_page', // Fonction qui affiche la page
        'dashicons-admin-generic',       // Icône du menu
        100                              // Position du menu
    );
}
add_action('admin_menu', 'configurateur_margelles_frais_port_menu');

// Fonction pour afficher la page d'options de frais de port
function configurateur_margelles_frais_port_page() {
    // Sauvegarder les frais de port si le formulaire est soumis
    if (isset($_POST['submit_frais_port'])) {
        foreach ($_POST['frais_port'] as $departement => $frais) {
            update_option('frais_port_' . $departement, sanitize_text_field($frais));
        }
        echo '<div class="updated"><p>Les frais de port ont été mis à jour.</p></div>';
    }

    // Afficher le formulaire pour les frais de port par département
    ?>
    <div class="wrap">
        <h1>Frais de port par département</h1>
        <form method="POST">
            <table class="form-table">
                <?php
                // Liste des départements
                $departements = array(
    "01" => "Ain",
    "02" => "Aisne",
    "03" => "Allier",
    "04" => "Alpes (Haute-Provence)",
    "05" => "Alpes (Hautes)",
    "06" => "Alpes Maritimes",
    "07" => "Ardèche",
    "08" => "Ardennes",
    "09" => "Ariège",
    "10" => "Aube",
    "11" => "Aude",
    "12" => "Aveyron",
    "13" => "Bouches du Rhône",
    "14" => "Calvados",
    "15" => "Cantal",
    "16" => "Charente",
    "17" => "Charente Maritime",
    "18" => "Cher",
    "19" => "Corrèze",
    "21" => "Côte d'Or",
    "22" => "Côtes d'Armor",
    "23" => "Creuse",
    "24" => "Dordogne",
    "25" => "Doubs",
    "26" => "Drôme",
    "27" => "Eure",
    "28" => "Eure-et-Loire",
    "29" => "Finistère",
    "30" => "Gard",
    "31" => "Haute-Garonne",
    "32" => "Gers",
    "33" => "Gironde",
    "34" => "Hérault",
    "35" => "Ille-et-Vilaine",
    "36" => "Indre",
    "37" => "Indre-et-Loire",
    "38" => "Isère",
    "39" => "Jura",
    "40" => "Landes",
    "41" => "Loir-et-Cher",
    "42" => "Loire",
    "43" => "Haute-Loire",
    "44" => "Loire Atlantique",
    "45" => "Loiret",
    "46" => "Lot",
    "47" => "Lot-et-Garonne",
    "48" => "Lozère",
    "49" => "Maine-et-Loire",
    "50" => "Manche",
    "51" => "Marne",
    "52" => "Haute-Marne",
    "53" => "Mayenne",
    "54" => "Meurthe-et-Moselle",
    "55" => "Meuse",
    "56" => "Morbihan",
    "57" => "Moselle",
    "58" => "Nièvre",
    "59" => "Nord",
    "60" => "Oise",
    "61" => "Orne",
    "62" => "Pas-de-Calais",
    "63" => "Puy-de-Dôme",
    "64" => "Pyrénées-Atlantiques",
    "65" => "Hautes-Pyrénées",
    "66" => "Pyrénées-Orientales",
    "67" => "Bas-Rhin",
    "68" => "Haut-Rhin",
    "69" => "Rhône",
    "70" => "Haute-Saône",
    "71" => "Saône-et-Loire",
    "72" => "Sarthe",
    "73" => "Savoie",
    "74" => "Haute-Savoie",
    "75" => "Paris",
    "76" => "Seine-Maritime",
    "77" => "Seine-et-Marne",
    "78" => "Yvelines",
    "79" => "Deux-Sèvres",
    "80" => "Somme",
    "81" => "Tarn",
    "82" => "Tarn-et-Garonne",
    "83" => "Var",
    "84" => "Vaucluse",
    "85" => "Vendée",
    "86" => "Vienne",
    "87" => "Haute-Vienne",
    "88" => "Vosges",
    "89" => "Yonne",
    "90" => "Territoire de Belfort",
    "91" => "Essonne",
    "92" => "Hauts-de-Seine",
    "93" => "Seine-Saint-Denis",
    "94" => "Val-de-Marne",
    "95" => "Val-d'Oise",
    "MC" => "Monaco"

                );
                
                foreach ($departements as $code => $nom) {
                    $frais_port = get_option('frais_port_' . $code, '');  // Récupérer le frais actuel
                    echo '
                    <tr>
                        <th scope="row">Frais de port (' . $nom . ' - ' . $code . ')</th>
                        <td><input type="text" name="frais_port[' . $code . ']" value="' . esc_attr($frais_port) . '" /></td>
                    </tr>';
                }
                ?>
            </table>
            <?php submit_button('Mettre à jour les frais de port', 'primary', 'submit_frais_port'); ?>
        </form>
    </div>
    <?php
}

// Fonction pour calculer les frais de port en fonction du département
function calculer_frais_port($code_departement) {
    $frais_port = get_option('frais_port_' . $code_departement, 0);  // Valeur par défaut 0 si non défini
    return $frais_port;
}

// // Exemple d'utilisation : récupérer le code département de l'utilisateur
// $code_departement_client = substr($adresse_postale, 0, 2); // Extraire les deux premiers chiffres du code postal
// $frais_port = calculer_frais_port($code_departement_client);

// Ajouter les frais de port personnalisés en fonction du département
function ajouter_frais_port_par_departement($cart) {
    if (is_admin() && !defined('DOING_AJAX')) {
        return;
    }

    // Récupérer le choix de livraison de la session, avec 'livraison' comme défaut
    $choix_livraison = WC()->session->get('choix_livraison', 'livraison');

    // Ne pas ajouter de frais si l'option est 'retrait'
    if ($choix_livraison === 'retrait') {
        return;
    }

    // Obtenir l'adresse de livraison du client
    $code_postal = WC()->customer->get_shipping_postcode();  // Récupérer le code postal
    $departement = substr($code_postal, 0, 2);  // Extraire les deux premiers chiffres pour obtenir le département

    // Calculer les frais de port en fonction du département
    $frais_port = get_option('frais_port_' . $departement, 0);  // 0 par défaut si aucun frais n'est défini

    // Ajouter les frais de port au total du panier
    if ($frais_port > 0) {
        $cart->add_fee('Frais de livraison', $frais_port);
    }
}
add_action('woocommerce_cart_calculate_fees', 'ajouter_frais_port_par_departement', 20);

// Action pour afficher les options de livraison sur la page de commande
add_action('woocommerce_checkout_before_order_review', 'afficher_choix_livraison');

/**
 * Affiche les options de livraison (domicile ou retrait) sur la page du panier.
 */
function afficher_choix_livraison() {
    $choix_livraison = WC()->session->get('choix_livraison', 'livraison');
    ?>
    <div class="choix-livraison-wrapper">
        <h4>Choisissez votre mode de livraison</h4>
        <div class="choix-livraison-container">
            <div class="option-livraison <?php echo $choix_livraison === 'livraison' ? 'selected' : ''; ?>" data-value="livraison">
                <div class="contenu-option">
                    <div class="icone-livraison">
                        <svg fill="#1B27A9" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" style="width: 40px; height: 40px;"><path d="M28.08,13.23,24.7,7.77A2,2,0,0,0,23,6.5H19V5a1,1,0,0,0-1-1H4A2,2,0,0,0,2,6V24a2,2,0,0,0,2,2h1.59a3.5,3.5,0,0,0,6.82,0h6.18a3.5,3.5,0,0,0,6.82,0H28a1,1,0,0,0,1-1V15A2,2,0,0,0,28.08,13.23ZM8,27.5A1.5,1.5,0,1,1,9.5,26,1.5,1.5,0,0,1,8,27.5Zm15,0A1.5,1.5,0,1,1,24.5,26,1.5,1.5,0,0,1,23,27.5ZM27,24H26.59a3.5,3.5,0,0,0-6.82,0H14.41a3.5,3.5,0,0,0-6.82,0H4V6H18V16h9Z"/></svg>
                    </div>
                    <span class="label-livraison">Livraison à domicile</span>
                </div>
            </div>
            <div class="option-livraison <?php echo $choix_livraison === 'retrait' ? 'selected' : ''; ?>" data-value="retrait">
                <div class="contenu-option">
                    <div class="icone-livraison">
                       <svg fill="#1B27A9" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" style="width: 40px; height: 40px;"><path d="M28.45,10.23,25,7.5V5a1,1,0,0,0-1-1H8A1,1,0,0,0,7,5V7.5L3.55,10.23a2,2,0,0,0-.9,1.69V26a1,1,0,0,0,1,1H28.35a1,1,0,0,0,1-1V11.92A2,2,0,0,0,28.45,10.23ZM9,7H23V9.33l-2.12,1.59a2,2,0,0,1-2.17,0L17,9.58l-1.72,1.34a2,2,0,0,1-2.17,0L11.39,9.58,9,7.83V7ZM27.35,25H4.65V12.78l3.47-2.6a2,2,0,0,1,2.17,0L12,11.52l1.71-1.34a2,2,0,0,1,2.17,0L17.59,11.52l1.72-1.34a2,2,0,0,1,2.17,0L24.1,11.48l3.25,2.44V25Z"/><path d="M13,16h6a1,1,0,0,0,0-2H13a1,1,0,0,0,0,2Z"/></svg>
                    </div>
                    <div class="groupe-label-livraison">
                        <span class="label-livraison">Retrait au dépôt</span>
                        <span class="adresse-livraison">DLV Concept 964 Chem. de l'Aérodrome, 42155 Saint-Léger-sur-Roanne</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .choix-livraison-wrapper { margin: 2em 0; }
        .option-livraison { border: 1px solid #e0e0e0; border-radius: 5px; padding: 15px; margin-bottom: 10px; cursor: pointer; background-color: #fff; }
        .option-livraison.selected { border: 2px solid #1B27A9; }
        .contenu-option { display: flex; align-items: center; width: 100%; }
        .icone-livraison { width: 40px; height: 40px; margin-right: 15px; }
        .groupe-label-livraison { display: flex; flex-direction: column; }
        .label-livraison { font-weight: bold; color: #1B27A9; }
        .adresse-livraison { font-size: 0.9em; color: #555; }
    </style>
    <script>
    jQuery(function($) {
        // Use a function for event binding to re-apply after checkout update
        function bind_delivery_option_events() {
            // Unbind first to avoid multiple bindings
            $('.option-livraison').off('click');

            // Bind the click event
            $('.option-livraison').on('click', function() {
                var selectedValue = $(this).data('value');
                if ($(this).hasClass('selected')) {
                    return;
                }

                // Update classes for instant visual feedback
                $('.option-livraison').removeClass('selected');
                $(this).addClass('selected');

                // AJAX call to update session
                $.ajax({
                    type: 'POST',
                    url: '<?php echo admin_url("admin-ajax.php"); ?>',
                    data: { action: 'definir_choix_livraison', choix_livraison: selectedValue },
                    success: function() {
                        // Trigger checkout update
                        $(document.body).trigger('update_checkout');
                    }
                });
            });
        }

        // Initial binding
        bind_delivery_option_events();

        // Re-bind after checkout is updated
        $(document.body).on('updated_checkout', function() {
            bind_delivery_option_events();
        });
    });
    </script>
    <?php
}

add_action('wp_ajax_definir_choix_livraison', 'definir_choix_livraison_ajax');
add_action('wp_ajax_nopriv_definir_choix_livraison', 'definir_choix_livraison_ajax');
function definir_choix_livraison_ajax() {
    if (isset($_POST['choix_livraison'])) {
        WC()->session->set('choix_livraison', sanitize_text_field($_POST['choix_livraison']));
        wp_send_json_success();
    } else {
        wp_send_json_error();
    }
}

// Rayon d'angle configuration for woocommerce

// saves the entered length value to the cart item
add_filter('woocommerce_add_cart_item_data', 'save_custom_length_field', 10, 2);
function save_custom_length_field($cart_item_data, $product_id) {
    if (!empty($_POST['custom_length'])) {
        $cart_item_data['custom_length'] = sanitize_text_field($_POST['custom_length']);
        // Ensure each entry is treated as a unique cart item
        $cart_item_data['unique_key'] = md5(microtime() . rand());
    }
    return $cart_item_data;
}

// displays the custom length on the cart and checkout pages.
add_filter('woocommerce_get_item_data', 'display_custom_length_in_cart', 10, 2);
function display_custom_length_in_cart($item_data, $cart_item) {
    if (isset($cart_item['custom_length'])) {
        $item_data[] = array(
            'key'   => 'Rayon',
            'value' => $cart_item['custom_length'] . ' cm',
        );
    }
    return $item_data;
}

// When the order is placed, save the custom length value as order metadata.
add_action('woocommerce_add_order_item_meta', 'save_custom_length_to_order', 10, 2);
function save_custom_length_to_order($item_id, $values) {
    if (isset($values['custom_length'])) {
        wc_add_order_item_meta($item_id, 'custom_length', $values['custom_length']);
    }
}

add_action('woocommerce_admin_order_item_headers', 'add_custom_length_column_header');
function add_custom_length_column_header() {
    echo '<th class="custom-length">Rayon</th>';
}

add_action('woocommerce_admin_order_item_values', 'add_custom_length_column_value', 10, 3);
function add_custom_length_column_value($product, $item, $item_id) {
    $custom_length = wc_get_order_item_meta($item_id, 'custom_length'); // Changed from 'custom_length' to 'Rayon'
    if ($custom_length) {
        echo '<td class="custom-length">' . esc_html($custom_length) . ' cm</td>';
    } else {
        echo '<td class="custom-length">—</td>';
    }
}

// Change the display of custom_length to Rayon
add_filter('woocommerce_order_item_display_meta_key', 'change_custom_length_display_name', 10, 3);
function change_custom_length_display_name($display_key, $meta, $item) {
    if ($meta->key === 'custom_length') {
        return 'Rayon';
    }
    return $display_key;
}

// Alternative approach using order item meta data
add_filter('woocommerce_order_item_get_formatted_meta_data', 'custom_formatted_meta_data', 10, 2);
function custom_formatted_meta_data($formatted_meta, $item) {
    foreach ($formatted_meta as $key => $meta) {
        if ($meta->key === 'custom_length') {
            $meta->display_key = 'Rayon';
            $meta->display_value = $meta->value . ' cm'; // Add 'cm' to the value
        }
    }
    return $formatted_meta;
}
