// Empêcher la soumission accidentelle des formulaires de création
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        // Empêcher la soumission avec Enter dans les champs de texte
        const createForms = document.querySelectorAll('#customer-create-form, #admin-create-form, #producer-create-form, #category-create-form');
        
        createForms.forEach(function(form) {
            if (!form) return;
            
            // Empêcher la soumission avec Enter sauf dans les boutons
            form.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    const target = e.target;
                    // Autoriser Enter seulement dans les boutons ou textarea
                    if (target.tagName === 'BUTTON' || target.tagName === 'TEXTAREA') {
                        return true;
                    }
                    // Empêcher Enter dans les inputs
                    if (target.tagName === 'INPUT' && target.type !== 'submit') {
                        e.preventDefault();
                        return false;
                    }
                }
            });

            // S'assurer que le formulaire se soumet uniquement via le bouton submit
            form.addEventListener('submit', function(e) {
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton && !submitButton.hasAttribute('data-submitted')) {
                    submitButton.setAttribute('data-submitted', 'true');
                    return true;
                }
            });
        });
    });
})();




