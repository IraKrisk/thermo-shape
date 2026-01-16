<?php

// Enqueue style
add_action( 'wp_enqueue_scripts', 'thermo_shape_style' );
				function thermo_shape_style() {
					wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
					wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style') ); 
				}

// Enqueue your script.js
function my_child_theme_enqueue_scripts() {
    wp_enqueue_script(
        'my-custom-script', // Handle
        get_stylesheet_directory_uri() . '/script.js', 
        array(), 
        null, 
        true // Load in footer
    );
}
add_action('wp_enqueue_scripts', 'my_child_theme_enqueue_scripts');              


// update CSS for admin dashboard
function ts_admin_style() {
    wp_enqueue_style('admin-styles', get_bloginfo( 'stylesheet_directory' ) . '/admin.css');
}
add_action('admin_enqueue_scripts', 'ts_admin_style');	


// Change the lang attribute in the HTML tag
function ts_change_html_lang( $output ) {
    // Set the language code
    return 'lang="hr"'; 
}
add_filter( 'language_attributes', 'ts_change_html_lang' );



// Single blog post - add word Pise in front of author name 
add_filter( 'astra_post_author', 'custom_astra_post_author' );
function custom_astra_post_author( $output ) {
    $author = get_the_author();

    // Custom output 
    return '<span class="posted-by"><span class="author-label">Pi&#353;e&nbsp;&nbsp;</span><span class="author-name">' . esc_html( $author ) . '</span>';  
}



// Single blog post - remove Previous / Next post navigation
add_filter( 'astra_single_post_navigation_enabled', '__return_false' );


// Remove Content AI from MathRank score
add_filter('rank_math/researches/tests', function ($tests, $type) {
    unset($tests['hasContentAI']);
    return $tests;
}, 10, 2);



// Noptin newsletter - remove defult browser form error tooltips
function childtheme_disable_noptin_browser_validation() {
    wp_register_script('disable-noptin-validation', '', [], '', true);
    wp_enqueue_script('disable-noptin-validation');

    $script = <<<JS
(function() {
    function disableValidationForNoptinForms() {
        const forms = document.querySelectorAll('.noptin-form-1');
        forms.forEach(function(form) {
            form.setAttribute('novalidate', 'true');

            // Remove native tooltips
            const fields = form.querySelectorAll('input, textarea, select');
            fields.forEach(function(field) {
                field.addEventListener('invalid', function(e) {
                    field.setCustomValidity('');
                });
                field.addEventListener('input', function(e) {
                    field.setCustomValidity('');
                });
            });

            // Prevent form submission if invalid 
            form.addEventListener('submit', function(e) {
                const invalidFields = form.querySelectorAll(':invalid');
                if (invalidFields.length > 0) {
                    e.preventDefault();
                }
            });
        });
    }

    // Run once DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        disableValidationForNoptinForms();
    });

    // Re-run when Noptin dynamically injects a form (e.g., popup)
    document.addEventListener('noptin:form:loaded', function() {
        disableValidationForNoptinForms();
    });
})();
JS;

    wp_add_inline_script('disable-noptin-validation', $script);
}
add_action('wp_enqueue_scripts', 'childtheme_disable_noptin_browser_validation');




// Noptin newsletter - make Name field required
function childtheme_require_noptin_first_name() {
    wp_register_script('noptin-require-first-name', '', [], '', true);
    wp_enqueue_script('noptin-require-first-name');

    $script = <<<JS
(function() {
    function requireFirstName() {
        document.querySelectorAll(".noptin-form-1").forEach(function(form) {
            const firstNameField = form.querySelector("input[name='noptin_fields[first_name]']");
            if (firstNameField) {
                firstNameField.setAttribute("required", "true");
            }
        });
    }

    document.addEventListener("DOMContentLoaded", requireFirstName);
    document.addEventListener("noptin:form:loaded", requireFirstName);
})();
JS;

    wp_add_inline_script('noptin-require-first-name', $script);
}
add_action('wp_enqueue_scripts', 'childtheme_require_noptin_first_name');




function force_firstname_required_noptin_custom() {
    wp_register_script('noptin-check-firstname', '', [], '', true);
    wp_enqueue_script('noptin-check-firstname');

    $script = <<<JS
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("#noptin-form-1");
    if (!form) return;

    form.addEventListener("submit", function (e) {
        const firstNameInput = form.querySelector("input[name='noptin_fields[first_name]']");
        if (!firstNameInput) return;

        const firstName = firstNameInput.value.trim();

        // Ako ime nije uneseno, zaustavi formu i prikaži poruku
        if (firstName === "") {
            e.preventDefault();

            // Očisti prethodne poruke (ako ih ima)
            const existingAlert = form.querySelector(".noptin-custom-error");
            if (existingAlert) existingAlert.remove();

            // Prikaži vlastitu poruku
            const error = document.createElement("div");
            error.textContent = "Molimo unesite ime.";
            error.style.color = "#1E1E1E";
            error.className = "noptin-custom-error";
            firstNameInput.insertAdjacentElement("afterend", error);

            // Fokus na polje
            firstNameInput.focus();
        }
    });
});
JS;

    wp_add_inline_script('noptin-check-firstname', $script);
}
add_action('wp_enqueue_scripts', 'force_firstname_required_noptin_custom');