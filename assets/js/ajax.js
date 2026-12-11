/**
 * Stories AJAX Requests JavaScript
 * Handles dynamic content loading via WordPress AJAX API.
 */

(function() {
    'use strict';

    window.StoriesAJAX = {
        /**
         * Filter stories dynamically via AJAX
         *
         * @param {string} postType - Post type slug to fetch
         * @param {number} page - Page number to retrieve
         * @param {function} callback - Function called with AJAX response
         */
        filterStories: function(postType, page, callback) {
            if (typeof window.storiesAjax === 'undefined') {
                console.error('storiesAjax is not defined');
                return;
            }

            const data = new URLSearchParams({
                action: 'stories_filter_posts',
                nonce: window.storiesAjax.nonce,
                post_type: postType || 'post',
                page: String(page || 1)
            });

            return fetch(window.storiesAjax.ajax_url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: data.toString()
            })
                .then(function(response) {
                    if (!response.ok) {
                        throw new Error('HTTP ' + response.status);
                    }

                    return response.json();
                })
                .then(function(response) {
                    if (response.success && typeof callback === 'function') {
                        callback(response.data);
                    }
                })
                .catch(function(error) {
                    console.error('Stories AJAX Error:', error);
                });
        }
    };

})();
