<?php
/**
 * Template part for displaying archive post's entry banner.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Astra
 * @since 4.0.0
 */


$astra_post_type      = ! empty( $args ) && ! empty( $args['post_type'] ) ? $args['post_type'] : astra_get_post_type();
$astra_banner_control = 'ast-dynamic-archive-' . esc_attr( $astra_post_type );

// If description is the only meta available in structure & its blank then no need to render banner markup.
$astra_archive_structure       = astra_get_option( $astra_banner_control . '-structure', array( $astra_banner_control . '-title', $astra_banner_control . '-description' ) );
$astra_get_archive_description = astra_get_archive_description( $astra_post_type );
if ( 1 === count( $astra_archive_structure ) && in_array( $astra_banner_control . '-description', $astra_archive_structure ) && empty( $astra_get_archive_description ) ) {
	return;
}


// Conditionally updating data section & class.
$astra_attr = 'class="ast-archive-entry-banner"';

if ( is_customize_preview() ) {
	$astra_attr = 'class="ast-archive-entry-banner ast-post-banner-highlight site-header-focus-item" data-section="' . esc_attr( $astra_banner_control ) . '"';
}

$astra_layout_type = astra_get_option( $astra_banner_control . '-layout' );
$astra_data_attrs  = 'data-post-type="' . $astra_post_type . '" data-banner-layout="' . $astra_layout_type . '"';

if ( 'layout-2' === $astra_layout_type && 'custom' === astra_get_option( $astra_banner_control . '-banner-width-type', 'fullwidth' ) ) {
	$astra_data_attrs .= 'data-banner-width-type="custom"';
}

$astra_background_type = astra_get_option( $astra_banner_control . '-banner-image-type', 'none' );
if ( 'layout-2' === $astra_layout_type && 'none' !== $astra_background_type ) {
	$astra_data_attrs .= 'data-banner-background-type="' . $astra_background_type . '"'; 
}  

?>


<section <?php echo wp_kses_post( $astra_attr . ' ' . $astra_data_attrs ); ?>>
	<div class="ast-container">
		<?php
		if ( is_customize_preview() ) {
			Astra_Builder_UI_Controller::render_banner_customizer_edit_button();
		}
			astra_banner_elements_order();
		?>
	</div>
	


	<h1>Ari pri&#269;a &#8211;
		<br>blog o tijelu, glavi i svemu između</h1>
	
	<div class="archive-blog-intro">
	<p>Dobrodošla u kutak stranice gdje ne pričamo (samo) o spravama. Ovdje su wellness priče iz
života. Priče koje dolaze iz prakse, iz dana punih obaveza, s treninzima, nesigurnostima i
navikama koje mijenjamo &#8211; malo po malo.</p>

<img src="../../../wp-content/uploads/2025/06/ornament.webp" alt="Dekorativni dizajnerski detalj">


	<p>Nisu savjeti, nego iskustva. Iskustva koja se pišu iskreno &#8211; o tijelu koje treba
pauzu, glavi koja traži tišinu, o vremenu koje je tvoje i o onim sitnicama koje dan čine
boljim. Bilo da si vlasnik studija, trenerica, terapeut, mama ili sve to u jednom &#8211; možda ćeš
se pronaći. I možda ćeš se &#8211; na kratko &#8211; zaustaviti i reći: &quot;E baš to mi je danas trebalo.&quot;</p>
	<p class="para-border">Prati Thermo Shape blog za inspiraciju, navike koje pomažu, priče koje vraćaju fokus &#8211;
malo više tebe u tvom danu.</p>
	<p>Thermo Shape blog donosi autentične wellness priče, iskustva iz prakse i male
svakodnevne navike koje poboljšavaju život. Inspiracija, ravnoteža i tišina &#8211; sve na jednom
mjestu.</p>
	</div>


</section>