<?php
/**
 * Header shim for block theme (child of Twenty Twenty-Five).
 * Нужен, чтобы get_header() работал без Deprecated и тянул блоковый header.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="wp-site-blocks">
    <?php
    // Для блоковых тем: выводим header template part, если функция доступна.
    if ( function_exists( 'block_header_area' ) ) {
        block_header_area(); // печатает блоковый header.html :contentReference[oaicite:1]{index=1}
    }
    ?>
