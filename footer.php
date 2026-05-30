<?php
/**
 * Aries Victoria — Global Footer
 *
 * @package AriasVictoria
 */
?>

  </div><!-- #content -->

  <?php aries_global( 'footer' ); ?>

  <?php
  /**
   * ARIA live region — screen reader announcements for dynamic content.
   * Cart updates, form submissions, etc. write into this element.
   */
  ?>
  <div
    id="av-live-region"
    class="av-live-region"
    aria-live="polite"
    aria-atomic="true"
    role="status">
  </div>

  <?php
  /**
   * Toast notification container — injected by ToastManager.init() in main.js.
   * Pre-rendered here for performance.
   */
  ?>
  <div
    id="av-toast-container"
    class="toast-container"
    aria-live="polite"
    aria-atomic="false"
    role="status">
  </div>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
