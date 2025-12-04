// assets/js/projects-filter.js

document.addEventListener('DOMContentLoaded', () => {
    const sortSelect = document.querySelector('#projects-sort');
    const projectsList = document.querySelector('#projects-list');
    const settings = window.ttfProjectsFilter || {};
    const ajaxUrl = settings.ajax_url;
    const nonce = settings.nonce;

    if (!sortSelect || !projectsList || !ajaxUrl || !nonce) {
        console.warn('Projects filter: missing DOM elements or settings.');
        return;
    }

    const fetchProjects = (sortValue) => {
        const formData = new FormData();
        formData.append('action', 'filter_projects');
        formData.append('sort', sortValue);
        formData.append('nonce', nonce);

        return fetch(ajaxUrl, {
            method: 'POST',
            body: formData,
        })
        .then((response) => {
            if (!response.ok) {
                throw new Error(`HTTP error: ${response.status}`);
            }
            return response.json();
        })
        .then((data) => {
            if (data?.success && data?.data?.html) {
                projectsList.innerHTML = data.data.html;
            } else {
                console.warn('Projects filter: unexpected response format.', data);
            }
        })
        .catch((error) => {
            console.error('Projects AJAX error:', error);
        });
    };

    sortSelect.addEventListener('change', (event) => {
        const sortValue = event.target.value;
        fetchProjects(sortValue);
    });
});
