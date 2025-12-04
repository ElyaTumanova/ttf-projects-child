# Тестовое задание WordPress-разработчика  
**Child Theme для Twenty Twenty-Five (FSE) + CPT Projects + ACF + AJAX**

---

## 1. Общий обзор

Проект выполнен в виде **дочерней темы** `ttf-projects-child` для WordPress-темы **Twenty Twenty-Five**.  
Реализованы все требования тестового задания:

- Custom Post Type **Projects**
- Таксономия **Категории проектов**
- ACF-поля
- Шаблоны `page-projects.php` и `single-projects.php`
- AJAX-сортировка проектов
- CSS Grid, адаптивная верстка, CSS-переменные
- Корректное подключение стилей и скриптов
- Использование `get_header()` / `get_footer()` в условиях блоковой темы (FSE)
- Разделение стилей на базовые и responsive

---

## 2. Структура проекта

```

ttf-projects-child/
│
├─ style.css
├─ responsive.css
├─ functions.php
├─ page-projects.php
├─ single-projects.php
├─ archive-projects.php
├─ header.php
├─ footer.php
│
├─ assets/
│   └─ js/
│       └─ projects-filter.js
│
└─ acf-json/
└─ group-project-fields.json

````

---

## 3. Custom Post Type — `projects`

CPT создан вручную через `register_post_type`.

### Основные возможности:
- slug: **`projects`**
- поддержка: title, editor, thumbnail, excerpt
- поддержка миниатюр через `add_theme_support( 'post-thumbnails' )`
- человекопонятные URL (ЧПУ)
- включён архив (см. раздел 9)

---

## 4. Таксономия — `project_category`

Иерархическая таксономия для проектов:

Термы, создаваемые автоматически:

- разработка
- дизайн
- верстка
- маркетинг

Используется в карточках и в одиночных проектах.

---

## 5. ACF поля

Для каждого проекта созданы следующие ACF-поля:

| Поле | Тип | Ключ |
|------|-----|------|
| Стоимость | Number | `cost` |
| Галерея проекта | Gallery | `gallery` |
| Доп. описание | WYSIWYG | `additional_description` |
| Время разработки | Text | `development_time` |

Экспорт ACF хранится в `acf-json/`.

---

## 6. Шаблоны

### `page-projects.php`
Страница со списком проектов и AJAX-сортировкой.

Особенности:
- CSS Grid
- адаптив через `responsive.css`
- вывод миниатюры или первого изображения галереи
- селект сортировки (дата ↑↓, стоимость ↑↓)
- динамическое обновление списка через AJAX

### `single-projects.php`
Шаблон одиночного проекта:

- название проекта
- категории
- контент
- ACF-поля (стоимость, доп. описание, время разработки)
- галерея или миниатюра, если галерея пустая

---

## 7. CSS и адаптивность

Используются CSS-переменные:

```css
:root {
    --color-primary: #111827;
    --color-accent: #2563eb;
    --card-radius: 14px;
}
````

Стили разделены:

* `style.css` — базовые стили и сетка
* `responsive.css` — медиазапросы:

  * Desktop ≥ 1400px
  * Tablet ≤ 991px
  * Mobile ≤ 480px

---

## 8. AJAX-сортировка

Реализована через стандартный WordPress AJAX:

### Эндпоинты:

* `wp_ajax_filter_projects`
* `wp_ajax_nopriv_filter_projects`

### Поддерживаемые варианты:

* По умолчанию
* Дата (новые → старые / старые → новые)
* Стоимость ↑ / ↓ (`meta_value_num`)

### Формат ответа:

```json
{
  "success": true,
  "data": {
    "html": "<div class='projects-grid'>...</div>"
  }
}
```

---

## 9. Особенность: архив CPT и страница `/projects/`

В задании есть противоречие:

### Требуется

1. **Включить архив CPT (`has_archive=true`)**
2. **Использовать шаблон `page-projects.php` для `/projects/`**

Но URL `/projects/` **не может быть одновременно архивом и страницей WordPress**.

### Решение:

* архив CPT включён, но вынесен на другой URL:

```
/projects-archive/
```

(через `has_archive => 'projects-archive'`)

* страница `/projects/` работает как **страница**, а не архив,
  и использует наш шаблон `page-projects.php`.
* при этом для архива создан отдельный шаблон `archive-projects.php`

Это полностью сохраняет соответствие заданию **и позволяет использовать собственный дизайн страницы проектов**.

---
## 10. Header / Footer в блоковой теме (FSE)

Родительская тема **Twenty Twenty-Five** является блоковой темой (Full Site Editing) и **не содержит** классических файлов `header.php` и `footer.php`.  
При этом в задании требуется:

> **Подключение header и footer родительской темы через `get_header()` / `get_footer()`**

Чтобы удовлетворить и требованиям задания, и особенностям FSE-тем:

- в дочернюю тему добавлены минимальные файлы `header.php` и `footer.php`;
- они вызываются из шаблонов через `get_header()` и `get_footer()` (как требует ТЗ);
- внутри они используют блоковые функции WordPress:
  - `block_header_area()`
  - `block_footer_area()`

Эти функции выводят **блоковый header и footer родительской темы**, расположенные в `parts/header.html` и `parts/footer.html`.


## 11. Рендер карточек проектов через функции

В задании указано, что AJAX-функция должна:

> получить значение из `$_POST['sort']`, сформировать `WP_Query`,  
> **вывести HTML карточек**, вернуть JSON

Чтобы обеспечить одинаковый HTML:

- при **обычном рендеринге страницы** (`page-projects.php`),
- и при **AJAX-сортировке** (`wp_ajax_filter_projects`),

разметка карточки вынесена в отдельные функции:

```php
ttf_get_project_card_html( $post_id );
ttf_get_projects_list_html( $args );
```

Зачем это сделано:

- DRY (Don’t Repeat Yourself): HTML карточки не дублируется в шаблоне и в AJAX.
- Единый источник правды: изменения в карточке вносятся в одном месте.
- Соответствие ТЗ: AJAX-обработчик действительно формирует HTML на PHP (как требуется), а не на JS.
- Повторное использование: функции можно вызвать из любого шаблона, виджета или шорткода.

Итог: карточка проекта представлена как отдельный компонент, который одинаково работает и на странице, и в AJAX.



