
<?php
/**
 * Title: BanaNet - Hero CTA
 * Slug: bananet/hero-cta
 * Categories: featured, banner
 * Description: Sekcja otwierająca z nagłówkiem i przyciskiem CTA.
 */
?>

<!-- wp:cover {"overlayColor":"accent-3","isUserOverlayColor":true,"minHeight":423,"minHeightUnit":"px","layout":{"type":"constrained"}} -->
<div class="wp-block-cover" style="min-height:423px">
  <span aria-hidden="true" class="wp-block-cover__background has-accent-3-background-color has-background-dim-100 has-background-dim"></span>

  <div class="wp-block-cover__inner-container">

    <!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading">
      <strong><?php esc_html_e( 'Internet bez kompromisów.', 'bananet' ); ?></strong>
    </h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p><?php esc_html_e( 'Szybki i stabilny internet światłowodowy dla Twojego domu i firmy.', 'bananet' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:buttons -->
    <div class="wp-block-buttons">

      <!-- wp:button -->
      <div class="wp-block-button">
        <a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>">
          <?php esc_html_e( 'Sprawdź dostępność', 'bananet' ); ?>
        </a>
      </div>
      <!-- /wp:button -->

    </div>
    <!-- /wp:buttons -->

  </div>
</div>
<!-- /wp:cover -->
