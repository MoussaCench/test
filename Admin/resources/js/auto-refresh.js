// Auto-refresh pour toutes les pages admin nécessaires
(function() {
    'use strict';

    // Pages qui nécessitent un auto-refresh
    const refreshablePages = {
        '/admin/dashboard': true,
        '/admin/orders': true,
        '/admin/producers': true,
        '/admin/products': true,
        '/admin/customers': true,
        '/admin/categories': true,
        '/admin/admins': true,
        '/admin/login-logs': true,
    };

    // Vérifier si la page actuelle nécessite un auto-refresh
    const currentPath = window.location.pathname;
    let needsRefresh = false;
    let refreshInterval = null;

    for (const path in refreshablePages) {
        if (currentPath.startsWith(path)) {
            needsRefresh = true;
            break;
        }
    }

    // Vérifier aussi pour les pages de détails
    if (currentPath.match(/\/admin\/(orders|producers|products|customers|categories|admins)\/\d+$/)) {
        needsRefresh = true;
    }

    if (!needsRefresh) {
        return;
    }

    const CHECK_INTERVAL = 30000; // 30 secondes

    function checkForUpdates() {
        // Ne pas vérifier si la page n'est pas visible
        if (document.hidden) {
            return;
        }

        // Ne pas vérifier si l'utilisateur est en train de remplir un formulaire
        const activeElement = document.activeElement;
        if (activeElement && (activeElement.tagName === 'INPUT' || activeElement.tagName === 'TEXTAREA' || activeElement.tagName === 'SELECT')) {
            return;
        }

        // Vérifier s'il y a de nouvelles données
        fetch(window.location.href, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
            },
            cache: 'no-cache'
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const newDoc = parser.parseFromString(html, 'text/html');
            
            // Méthode 1: Comparer les tables
            const currentTable = document.querySelector('table tbody');
            const newTable = newDoc.querySelector('table tbody');
            
            if (currentTable && newTable) {
                const currentRows = currentTable.querySelectorAll('tr').length;
                const newRows = newTable.querySelectorAll('tr').length;
                
                if (newRows !== currentRows) {
                    console.log('Auto-refresh: Nombre de lignes changé', currentRows, '->', newRows);
                    window.location.reload();
                    return;
                }
                
                // Comparer le contenu de la première ligne
                if (currentRows > 0 && newRows > 0) {
                    const currentFirstRow = currentTable.querySelector('tr:first-child');
                    const newFirstRow = newTable.querySelector('tr:first-child');
                    
                    if (currentFirstRow && newFirstRow) {
                        const currentText = currentFirstRow.textContent.trim();
                        const newText = newFirstRow.textContent.trim();
                        
                        if (currentText !== newText) {
                            console.log('Auto-refresh: Contenu de la première ligne changé');
                            window.location.reload();
                            return;
                        }
                    }
                }
            }

            // Méthode 2: Pour le dashboard, comparer les statistiques
            if (currentPath === '/admin/dashboard' || currentPath.startsWith('/admin/dashboard')) {
                const currentStats = document.querySelectorAll('[class*="text-3xl"], [class*="text-2xl"]');
                const newStats = newDoc.querySelectorAll('[class*="text-3xl"], [class*="text-2xl"]');
                
                if (currentStats.length > 0 && newStats.length > 0) {
                    for (let i = 0; i < Math.min(currentStats.length, newStats.length); i++) {
                        if (currentStats[i].textContent.trim() !== newStats[i].textContent.trim()) {
                            console.log('Auto-refresh: Statistiques changées');
                            window.location.reload();
                            return;
                        }
                    }
                }
            }

            // Méthode 3: Comparer les badges de statut
            const currentStatusBadges = document.querySelectorAll('[class*="bg-blue-100"], [class*="bg-yellow-100"], [class*="bg-green-100"], [class*="bg-red-100"]');
            const newStatusBadges = newDoc.querySelectorAll('[class*="bg-blue-100"], [class*="bg-yellow-100"], [class*="bg-green-100"], [class*="bg-red-100"]');
            
            if (currentStatusBadges.length !== newStatusBadges.length) {
                console.log('Auto-refresh: Nombre de badges changé', currentStatusBadges.length, '->', newStatusBadges.length);
                window.location.reload();
                return;
            }

            // Méthode 4: Comparer les liens vers les détails
            const currentLinks = document.querySelectorAll('a[href*="/admin/orders/"], a[href*="/admin/producers/"], a[href*="/admin/products/"], a[href*="/admin/customers/"]');
            const newLinks = newDoc.querySelectorAll('a[href*="/admin/orders/"], a[href*="/admin/producers/"], a[href*="/admin/products/"], a[href*="/admin/customers/"]');
            
            if (currentLinks.length !== newLinks.length) {
                console.log('Auto-refresh: Nombre de liens changé', currentLinks.length, '->', newLinks.length);
                window.location.reload();
                return;
            }

            // Méthode 5: Pour les pages de détails, comparer le contenu principal
            if (currentPath.match(/\/admin\/(orders|producers|products|customers)\/\d+$/)) {
                const currentContent = document.querySelector('h1, h2, [class*="rounded-xl"]');
                const newContent = newDoc.querySelector('h1, h2, [class*="rounded-xl"]');
                
                if (currentContent && newContent) {
                    const currentText = currentContent.textContent.trim().substring(0, 100);
                    const newText = newContent.textContent.trim().substring(0, 100);
                    
                    if (currentText !== newText) {
                        console.log('Auto-refresh: Contenu de la page changé');
                        window.location.reload();
                        return;
                    }
                }
            }
        })
        .catch(error => {
            console.log('Erreur lors de la vérification des mises à jour:', error);
        });
    }

    // Démarrer la vérification périodique
    if (needsRefresh) {
        console.log('Auto-refresh activé pour:', currentPath);
        refreshInterval = setInterval(checkForUpdates, CHECK_INTERVAL);
        
        // Vérifier aussi quand la page redevient visible
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                checkForUpdates();
            }
        });
        
        // Vérifier immédiatement après le chargement de la page
        if (document.readyState === 'complete') {
            setTimeout(checkForUpdates, 5000);
        } else {
            window.addEventListener('load', function() {
                setTimeout(checkForUpdates, 5000);
            });
        }
    }

    // Nettoyer l'intervalle quand la page est déchargée
    window.addEventListener('beforeunload', function() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
    });
})();
