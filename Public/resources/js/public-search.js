(function() {
    'use strict';

    // Fonction pour effectuer la recherche AJAX
    function performSearch(form, containerSelector) {
        const formData = new FormData(form);
        const url = new URL(form.action || window.location.href);
        
        // Ajouter les paramètres de recherche à l'URL
        for (const [key, value] of formData.entries()) {
            if (value && value.trim() !== '') {
                url.searchParams.set(key, value);
            } else {
                url.searchParams.delete(key);
            }
        }

        // Ajouter le paramètre AJAX
        url.searchParams.set('ajax', '1');

        // Afficher le loader
        const container = document.querySelector(containerSelector);
        if (!container) {
            console.error('Container non trouvé:', containerSelector);
            return;
        }
        
        const originalContent = container.innerHTML;
        container.style.opacity = '0.5';
        container.innerHTML = '<div class="flex justify-center items-center py-12"><div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div></div>';

        // Effectuer la requête AJAX
        fetch(url.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
            },
            cache: 'no-cache',
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau: ' + response.status);
            }
            return response.text();
        })
        .then(html => {
            if (container) {
                container.innerHTML = html;
                container.style.opacity = '1';
                // Réinitialiser les événements de pagination si nécessaire
                initPaginationLinks();
            }
            // Mettre à jour l'URL sans recharger
            const cleanUrl = url.toString().replace('&ajax=1', '').replace('ajax=1', '').replace('?&', '?').replace(/&$/, '');
            window.history.pushState({}, '', cleanUrl);
        })
        .catch(error => {
            console.error('Erreur recherche:', error);
            if (container) {
                container.innerHTML = originalContent;
                container.style.opacity = '1';
                alert('Erreur lors de la recherche. Veuillez réessayer.');
            }
        });
    }

    // Fonction pour réinitialiser les liens de pagination
    function initPaginationLinks() {
        // Les liens de pagination fonctionnent normalement, pas besoin de traitement spécial
    }

    // Debounce function
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Initialiser la recherche
    function initSearchForm(formId, containerSelector) {
        const form = document.getElementById(formId);
        if (!form) return;

        const searchInput = form.querySelector('input[name="search"]');
        const searchButton = form.querySelector('button.search-btn') || form.querySelector('button[type="button"]');
        const selects = form.querySelectorAll('select');
        const dateInputs = form.querySelectorAll('input[type="date"]');

        // Recherche en temps réel avec debounce
        if (searchInput) {
            const debouncedSearch = debounce(() => {
                performSearch(form, containerSelector);
            }, 300);

            searchInput.addEventListener('input', (e) => {
                debouncedSearch();
            });

            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    debouncedSearch.cancel && debouncedSearch.cancel();
                    performSearch(form, containerSelector);
                }
            });
        }

        // Bouton de recherche
        if (searchButton) {
            searchButton.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                performSearch(form, containerSelector);
                return false;
            });
        }

        // Filtres (selects et dates)
        [...selects, ...dateInputs].forEach(element => {
            element.addEventListener('change', () => {
                performSearch(form, containerSelector);
            });
        });

        // Empêcher la soumission normale
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            e.stopPropagation();
            performSearch(form, containerSelector);
            return false;
        });
    }

    // Initialiser tous les formulaires
    function init() {
        initSearchForm('producer-products-search-form', '#products-table-container');
        initSearchForm('producer-orders-search-form', '#orders-list-container');
        initSearchForm('customer-orders-search-form', '#orders-list-container');
    }

    // Démarrer quand le DOM est prêt
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Réessayer après un court délai
    setTimeout(init, 200);
})();
