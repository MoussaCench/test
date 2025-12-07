// Système de recherche AJAX fluide pour l'admin
class AdminSearch {
    constructor(formSelector, options = {}) {
        this.form = document.querySelector(formSelector);
        this.options = {
            debounce: 500,
            minLength: 0,
            updateUrl: true,
            showLoader: true,
            ...options
        };
        
        if (!this.form) return;
        
        this.init();
    }
    
    init() {
        // Vérifier que ce n'est pas un formulaire de création/modification
        if (this.form.method && this.form.method.toUpperCase() === 'POST') {
            console.log('AdminSearch ignoré: formulaire POST détecté');
            return;
        }
        
        const action = this.form.action || '';
        if (action.includes('/create') || action.includes('/edit') || 
            action.includes('/store') || action.includes('/update')) {
            console.log('AdminSearch ignoré: formulaire de création/modification détecté');
            return;
        }
        
        const searchInputs = this.form.querySelectorAll('input[type="text"], input[type="search"], select');
        const submitButton = this.form.querySelector('button[type="submit"]');
        
        console.log('AdminSearch init', {
            form: this.form,
            inputs: searchInputs.length,
            submitButton: submitButton
        });
        
        // Créer un loader
        if (this.options.showLoader) {
            this.createLoader();
        }
        
        // Écouter les changements sur les inputs - UNIQUEMENT ceux avec name="search" ou dans un formulaire de recherche
        searchInputs.forEach(input => {
            // Ignorer les inputs dans les formulaires de création/modification
            if (input.closest('form[method="POST"]') || 
                input.closest('#customer-create-form') || 
                input.closest('#admin-create-form') || 
                input.closest('#producer-create-form') || 
                input.closest('#category-create-form')) {
                return;
            }
            
            if (input.type === 'text' || input.type === 'search') {
                let timeout;
                input.addEventListener('input', (e) => {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        console.log('Recherche déclenchée depuis input:', input.name, input.value);
                        this.performSearch();
                    }, this.options.debounce);
                });
            } else if (input.tagName === 'SELECT') {
                input.addEventListener('change', () => {
                    console.log('Recherche déclenchée depuis select:', input.name, input.value);
                    this.performSearch();
                });
            }
        });
        
        // Empêcher le submit classique
        if (submitButton) {
            submitButton.addEventListener('click', (e) => {
                e.preventDefault();
                console.log('Recherche déclenchée depuis bouton');
                this.performSearch();
            });
        }
        
        this.form.addEventListener('submit', (e) => {
            e.preventDefault();
            console.log('Recherche déclenchée depuis submit');
            this.performSearch();
        });
    }
    
    createLoader() {
        this.loader = document.createElement('div');
        this.loader.className = 'search-loader hidden';
        this.loader.innerHTML = `
            <div class="flex items-center justify-center p-4">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-primary-600"></div>
                <span class="ml-2 text-sm text-neutral-600">Recherche en cours...</span>
            </div>
        `;
        this.form.parentNode.insertBefore(this.loader, this.form.nextSibling);
    }
    
    async performSearch() {
        console.log('performSearch appelé');
        
        if (this.options.showLoader && this.loader) {
            this.loader.classList.remove('hidden');
        }
        
        const formData = new FormData(this.form);
        const params = new URLSearchParams();
        
        // Ajouter tous les paramètres du formulaire
        for (const [key, value] of formData.entries()) {
            if (value) {
                params.append(key, value);
            }
        }
        
        const url = this.form.action || window.location.pathname;
        const fullUrl = `${url}?${params.toString()}`;
        
        console.log('URL de recherche:', fullUrl);
        
        try {
            const response = await fetch(fullUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                }
            });
            
            if (!response.ok) {
                throw new Error('Erreur lors de la recherche');
            }
            
            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Trouver le conteneur de résultats - méthode robuste
            const findResultsContainer = (doc) => {
                // 1. Chercher #results-container d'abord (le plus spécifique)
                let container = doc.querySelector('#results-container');
                if (container) return container;
                
                // 2. Chercher la div qui contient une table (méthode compatible)
                const tables = doc.querySelectorAll('table');
                if (tables.length > 0) {
                    const table = tables[0];
                    // Chercher le parent avec les classes spécifiques
                    container = table.closest('.bg-white.rounded-xl.shadow-md.overflow-hidden');
                    if (container) return container;
                    // Sinon retourner le parent direct
                    if (table.parentElement) return table.parentElement;
                }
                
                // 3. Chercher .grid
                container = doc.querySelector('.grid');
                if (container) return container;
                
                // 4. Dernier recours : chercher toute div avec shadow-md
                container = doc.querySelector('.bg-white.rounded-xl.shadow-md');
                if (container) return container;
                
                return null;
            };
            
            const newContent = findResultsContainer(doc);
            const currentContent = findResultsContainer(document);
            
            console.log('Conteneurs trouvés:', {
                newContent: newContent ? newContent.id || newContent.className : null,
                currentContent: currentContent ? currentContent.id || currentContent.className : null
            });
            
            if (newContent && currentContent) {
                // Animation de fade out
                currentContent.style.opacity = '0';
                currentContent.style.transition = 'opacity 0.2s ease-in-out';
                
                setTimeout(() => {
                    currentContent.innerHTML = newContent.innerHTML;
                    console.log('Contenu mis à jour');
                    // Animation de fade in
                    setTimeout(() => {
                        currentContent.style.opacity = '1';
                    }, 50);
                }, 200);
            } else {
                console.warn('Conteneur de résultats non trouvé', { 
                    newContent: !!newContent, 
                    currentContent: !!currentContent,
                    docBody: doc.body ? 'exists' : 'missing'
                });
            }
            
            // Mettre à jour la pagination
            const findPaginationContainer = (doc) => {
                // 1. Chercher #pagination-container d'abord
                let pagination = doc.querySelector('#pagination-container');
                if (pagination) return pagination;
                
                // 2. Chercher .px-6.py-4.border-t (structure de pagination Laravel)
                pagination = doc.querySelector('.px-6.py-4.border-t');
                if (pagination) return pagination;
                
                // 3. Chercher .mt-6 (autre structure possible)
                pagination = doc.querySelector('.mt-6');
                if (pagination && pagination.querySelector('nav')) return pagination;
                
                // 4. Chercher directement nav (pagination Laravel)
                pagination = doc.querySelector('nav[role="navigation"]');
                if (pagination && pagination.parentElement) return pagination.parentElement;
                
                return null;
            };
            
            const newPagination = findPaginationContainer(doc);
            const currentPagination = findPaginationContainer(document);
            
            if (newPagination && currentPagination) {
                currentPagination.innerHTML = newPagination.innerHTML;
            } else if (newPagination) {
                // Si le conteneur de pagination n'existe pas, le créer
                const resultsContainer = findResultsContainer(document);
                if (resultsContainer) {
                    const paginationDiv = document.createElement('div');
                    paginationDiv.id = 'pagination-container';
                    paginationDiv.className = 'px-6 py-4 border-t border-neutral-200';
                    paginationDiv.innerHTML = newPagination.innerHTML;
                    resultsContainer.appendChild(paginationDiv);
                }
            }
            
            // Mettre à jour l'URL sans recharger
            if (this.options.updateUrl) {
                window.history.pushState({}, '', fullUrl);
            }
            
            
        } catch (error) {
            console.error('Erreur recherche:', error);
            // En cas d'erreur, soumettre le formulaire normalement
            this.form.submit();
        } finally {
            if (this.options.showLoader && this.loader) {
                this.loader.classList.add('hidden');
            }
        }
    }
}

// Initialiser la recherche sur toutes les pages
document.addEventListener('DOMContentLoaded', function() {
    // Fonction pour vérifier si un formulaire est un formulaire de recherche (pas de création/modification)
    function isSearchForm(form) {
        // Ne pas traiter les formulaires POST (création/modification)
        if (form.method && form.method.toUpperCase() === 'POST') {
            return false;
        }
        // Ne pas traiter les formulaires qui pointent vers create, edit, store, update
        const action = form.action || '';
        if (action.includes('/create') || action.includes('/edit') || 
            action.includes('/store') || action.includes('/update')) {
            return false;
        }
        // Ne pas traiter les formulaires avec des IDs spécifiques de création
        if (form.id && (form.id.includes('create') || form.id.includes('edit'))) {
            return false;
        }
        // Ne traiter que les formulaires GET qui pointent vers index
        return form.method === 'GET' || !form.method || action.includes('/index') || action.includes('?');
    }
    
    // Recherche pour producteurs - priorité à #search-form
    const producerForm = document.querySelector('#search-form');
    if (producerForm && isSearchForm(producerForm)) {
        console.log('Initialisation recherche producteurs');
        new AdminSearch('#search-form');
    }
    
    // Recherche pour produits
    const productsForm = document.querySelector('form[action*="products"]');
    if (productsForm && isSearchForm(productsForm)) {
        new AdminSearch('form[action*="products"]');
    }
    
    // Recherche pour commandes
    const ordersForm = document.querySelector('form[action*="orders"]');
    if (ordersForm && isSearchForm(ordersForm)) {
        new AdminSearch('form[action*="orders"]');
    }
    
    // Recherche pour catégories
    const categoriesForm = document.querySelector('form[action*="categories"]');
    if (categoriesForm && isSearchForm(categoriesForm)) {
        new AdminSearch('form[action*="categories"]');
    }
    
    // Recherche pour clients - UNIQUEMENT le formulaire de recherche (#search-form)
    const customersSearchForm = document.querySelector('#search-form[action*="customers"]');
    if (customersSearchForm && isSearchForm(customersSearchForm)) {
        new AdminSearch('#search-form[action*="customers"]');
    }
    
    // Recherche pour admins
    const adminsForm = document.querySelector('form[action*="admins"]');
    if (adminsForm && isSearchForm(adminsForm)) {
        new AdminSearch('form[action*="admins"]');
    }
    
    // Recherche pour logs
    const logsForm = document.querySelector('form[action*="login-logs"]');
    if (logsForm && isSearchForm(logsForm)) {
        new AdminSearch('form[action*="login-logs"]');
    }
});

