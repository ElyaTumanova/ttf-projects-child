<?php
/**
 * Footer shim for block theme (child of Twenty Twenty-Five).
 */
    // Закрываем основной контейнер, который открыли в header.php
    if ( function_exists( 'block_footer_area' ) ) {
        block_footer_area(); // печатает блоковый footer template part
    }
?>
</div><!-- .wp-site-blocks -->

<?php wp_footer(); ?>
</body>
</html>
