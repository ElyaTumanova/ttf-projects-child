<?php
/**
 * Template Name: Projects Page
 * Template Post Type: page
 * Description: Вывод всех проектов с AJAX-сортировкой.
 */

get_header();
?>

<main class="projects-page">
    <header class="projects-page__header">
        <h1 class="projects-page__title">
            <?php echo esc_html( get_the_title() ); ?>
        </h1>

        <div class="projects-page__sort">
            <label for="projects-sort" class="screen-reader-text">Сортировка проектов</label>
            <select id="projects-sort" name="projects-sort">
                <option value="default">По умолчанию</option>
                <option value="date_desc">По дате (сначала новые)</option>
                <option value="date_asc">По дате (сначала старые)</option>
                <option value="cost_asc">Стоимость ↑</option>
                <option value="cost_desc">Стоимость ↓</option>
            </select>
        </div>
    </header>

    <section id="projects-list">
        <?php
        // Первичный вывод проектов без сортировки (дефолтная)
        echo ttf_get_projects_list_html();
        ?>
    </section>
</main>

<?php
get_footer();
