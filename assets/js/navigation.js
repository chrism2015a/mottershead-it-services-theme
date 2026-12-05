/**
 * Navigation JavaScript for Mottershead IT Services Theme
 *
 * Handles keyboard navigation and focus management for the main navigation menu
 *
 * @package Mottershead_IT_Services
 */

(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        
        // Skip to main navigation
        var skipLink = document.querySelector('.skip-link');
        var mainNav = document.getElementById('site-navigation');
        
        if (skipLink && mainNav) {
            skipLink.addEventListener('click', function() {
                mainNav.focus();
            });
        }
        
        // Keyboard navigation for dropdown menus
        var menus = document.querySelectorAll('.main-navigation');
        
        menus.forEach(function(menu) {
            var links = menu.querySelectorAll('a');
            
            links.forEach(function(link) {
                link.addEventListener('keydown', function(e) {
                    var key = e.key;
                    var currentItem = e.target;
                    var parentMenu = currentItem.closest('ul');
                    var allLinks = Array.from(parentMenu.querySelectorAll('a'));
                    var currentIndex = allLinks.indexOf(currentItem);
                    
                    // Arrow Right - Open submenu if exists
                    if (key === 'ArrowRight') {
                        var submenu = currentItem.nextElementSibling;
                        if (submenu && submenu.tagName === 'UL') {
                            e.preventDefault();
                            submenu.querySelector('a').focus();
                        }
                    }
                    
                    // Arrow Left - Return to parent
                    if (key === 'ArrowLeft') {
                        var parentItem = parentMenu.closest('li');
                        if (parentItem) {
                            e.preventDefault();
                            parentItem.querySelector('a').focus();
                        }
                    }
                    
                    // Arrow Down - Next item
                    if (key === 'ArrowDown' && currentIndex < allLinks.length - 1) {
                        e.preventDefault();
                        allLinks[currentIndex + 1].focus();
                    }
                    
                    // Arrow Up - Previous item
                    if (key === 'ArrowUp' && currentIndex > 0) {
                        e.preventDefault();
                        allLinks[currentIndex - 1].focus();
                    }
                    
                    // Escape - Close submenu
                    if (key === 'Escape') {
                        var parentLi = currentItem.closest('li');
                        if (parentLi && parentLi.parentElement) {
                            var grandParent = parentLi.parentElement.closest('li');
                            if (grandParent) {
                                grandParent.querySelector('a').focus();
                            }
                        }
                    }
                });
            });
        });
        
    });

})();
