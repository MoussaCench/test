// Auto-refresh pour toutes les pages Public (producteurs et clients)
(function() {
    'use strict';

    // Pages producteur qui nécessitent un auto-refresh
    const producerPages = [
        '/producteur/dashboard',
        '/producteur/commandes',
        '/producteur/commande/',
        '/producteur/produits',
    ];

    // Pages client qui nécessitent un auto-refresh
    const clientPages = [
        '/client/dashboard',
        '/client/commandes',
        '/client/commande/',
    ];

    // Vérifier si la page actuelle nécessite un auto-refresh
    const currentPath = window.location.pathname;
    
    // Désactiver l'auto-refresh si l'utilisateur est en train de rechercher/filtrer
    const hasSearchParams = window.location.search && window.location.search.length > 0;
    if (hasSearchParams) {
        console.log('Auto-refresh désactivé: paramètres de recherche présents');
        return;
    }
    
    let needsRefresh = false;
    let isProducer = false;
    let isClient = false;

    for (const path of producerPages) {
        if (currentPath.startsWith(path)) {
            // Ne pas activer sur les pages de recherche/filtrage
            if (currentPath === '/producteur/produits' || currentPath === '/producteur/commandes') {
                // Vérifier si des paramètres de recherche sont présents
                if (!hasSearchParams) {
                    needsRefresh = true;
                    isProducer = true;
                }
            } else {
                needsRefresh = true;
                isProducer = true;
            }
            break;
        }
    }

    if (!needsRefresh) {
        for (const path of clientPages) {
            if (currentPath.startsWith(path)) {
                // Ne pas activer sur les pages de recherche/filtrage
                if (currentPath === '/client/commandes') {
                    if (!hasSearchParams) {
                        needsRefresh = true;
                        isClient = true;
                    }
                } else {
                    needsRefresh = true;
                    isClient = true;
                }
                break;
            }
        }
    }

    if (!needsRefresh) {
        return;
    }

    const CHECK_INTERVAL = 90000; // 90 secondes (réduit pour moins de rechargements)
    let refreshInterval = null;
    
    console.log('Auto-refresh activé pour:', currentPath, isProducer ? '(Producteur)' : '(Client)');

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
            
            // === PAGES PRODUCTEUR ===
            if (isProducer) {
                // Dashboard producteur
                if (currentPath === '/producteur/dashboard' || currentPath.startsWith('/producteur/dashboard')) {
                    const currentOrders = document.querySelectorAll('a[href*="/producteur/commande/"]');
                    const newOrders = newDoc.querySelectorAll('a[href*="/producteur/commande/"]');
                    
                    if (currentOrders.length !== newOrders.length) {
                        console.log('Auto-refresh: Nombre de commandes changé', currentOrders.length, '->', newOrders.length);
                        window.location.reload();
                        return;
                    }
                    
                    // Comparer les statistiques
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
                
                // Liste des commandes producteur
                if (currentPath === '/producteur/commandes' || currentPath.startsWith('/producteur/commandes')) {
                    const currentOrders = document.querySelectorAll('a[href*="/producteur/commande/"]');
                    const newOrders = newDoc.querySelectorAll('a[href*="/producteur/commande/"]');
                    
                    if (currentOrders.length !== newOrders.length) {
                        console.log('Auto-refresh: Nombre de commandes changé', currentOrders.length, '->', newOrders.length);
                        window.location.reload();
                        return;
                    }
                    
                    // Comparer le contenu de la première commande
                    if (currentOrders.length > 0 && newOrders.length > 0) {
                        const currentFirstOrder = currentOrders[0].closest('a');
                        const newFirstOrder = newOrders[0];
                        
                        if (currentFirstOrder && newFirstOrder) {
                            const currentText = currentFirstOrder.textContent.trim();
                            const newText = newFirstOrder.textContent.trim();
                            
                            if (currentText !== newText) {
                                console.log('Auto-refresh: Nouvelle commande détectée');
                                window.location.reload();
                                return;
                            }
                        }
                    }
                }
                
                // Détails d'une commande producteur
                if (currentPath.match(/\/producteur\/commande\/\d+$/)) {
                    const currentStatus = document.querySelector('[class*="bg-blue-100"], [class*="bg-yellow-100"], [class*="bg-green-100"], [class*="bg-orange-100"]');
                    const newStatus = newDoc.querySelector('[class*="bg-blue-100"], [class*="bg-yellow-100"], [class*="bg-green-100"], [class*="bg-orange-100"]');
                    
                    if (currentStatus && newStatus) {
                        const currentStatusText = currentStatus.textContent.trim();
                        const newStatusText = newStatus.textContent.trim();
                        
                        if (currentStatusText !== newStatusText) {
                            console.log('Auto-refresh: Statut de commande changé', currentStatusText, '->', newStatusText);
                            window.location.reload();
                            return;
                        }
                    }
                }
                
                // Liste des produits producteur
                if (currentPath === '/producteur/produits' || currentPath.startsWith('/producteur/produits')) {
                    const currentProducts = document.querySelectorAll('table tbody tr, [class*="rounded-xl"]');
                    const newProducts = newDoc.querySelectorAll('table tbody tr, [class*="rounded-xl"]');
                    
                    if (currentProducts.length !== newProducts.length) {
                        console.log('Auto-refresh: Nombre de produits changé');
                        window.location.reload();
                        return;
                    }
                    
                    // Vérifier les badges de statut
                    const currentBadges = document.querySelectorAll('[class*="bg-green-100"], [class*="bg-yellow-100"], [class*="bg-blue-100"], [class*="bg-red-100"]');
                    const newBadges = newDoc.querySelectorAll('[class*="bg-green-100"], [class*="bg-yellow-100"], [class*="bg-blue-100"], [class*="bg-red-100"]');
                    
                    if (currentBadges.length !== newBadges.length) {
                        console.log('Auto-refresh: Statuts de produits changés');
                        window.location.reload();
                        return;
                    }
                }
            }
            
            // === PAGES CLIENT ===
            if (isClient) {
                // Dashboard client
                if (currentPath === '/client/dashboard' || currentPath.startsWith('/client/dashboard')) {
                    const currentOrders = document.querySelectorAll('a[href*="/client/commande/"]');
                    const newOrders = newDoc.querySelectorAll('a[href*="/client/commande/"]');
                    
                    if (currentOrders.length !== newOrders.length) {
                        console.log('Auto-refresh: Nombre de commandes changé', currentOrders.length, '->', newOrders.length);
                        window.location.reload();
                        return;
                    }
                    
                    // Comparer les statistiques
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
                
                // Liste des commandes client
                if (currentPath === '/client/commandes' || currentPath.startsWith('/client/commandes')) {
                    const currentOrders = document.querySelectorAll('a[href*="/client/commande/"]');
                    const newOrders = newDoc.querySelectorAll('a[href*="/client/commande/"]');
                    
                    if (currentOrders.length !== newOrders.length) {
                        console.log('Auto-refresh: Nombre de commandes changé', currentOrders.length, '->', newOrders.length);
                        window.location.reload();
                        return;
                    }
                    
                    // Vérifier les badges de statut
                    const currentBadges = document.querySelectorAll('[class*="bg-blue-100"], [class*="bg-yellow-100"], [class*="bg-green-100"], [class*="bg-orange-100"]');
                    const newBadges = newDoc.querySelectorAll('[class*="bg-blue-100"], [class*="bg-yellow-100"], [class*="bg-green-100"], [class*="bg-orange-100"]');
                    
                    if (currentBadges.length !== newBadges.length) {
                        console.log('Auto-refresh: Statuts de commandes changés');
                        window.location.reload();
                        return;
                    }
                }
                
                // Détails d'une commande client
                if (currentPath.match(/\/client\/commande\/\d+$/)) {
                    const currentStatus = document.querySelector('[class*="bg-blue-100"], [class*="bg-yellow-100"], [class*="bg-green-100"], [class*="bg-orange-100"]');
                    const newStatus = newDoc.querySelector('[class*="bg-blue-100"], [class*="bg-yellow-100"], [class*="bg-green-100"], [class*="bg-orange-100"]');
                    
                    if (currentStatus && newStatus) {
                        const currentStatusText = currentStatus.textContent.trim();
                        const newStatusText = newStatus.textContent.trim();
                        
                        if (currentStatusText !== newStatusText) {
                            console.log('Auto-refresh: Statut de commande changé', currentStatusText, '->', newStatusText);
                            window.location.reload();
                            return;
                        }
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
        refreshInterval = setInterval(checkForUpdates, CHECK_INTERVAL);
        
        // Vérifier aussi quand la page redevient visible
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                checkForUpdates();
            }
        });
        
        // Vérifier immédiatement après le chargement de la page (délai augmenté)
        if (document.readyState === 'complete') {
            setTimeout(checkForUpdates, 15000); // 15 secondes au lieu de 5
        } else {
            window.addEventListener('load', function() {
                setTimeout(checkForUpdates, 15000);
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
