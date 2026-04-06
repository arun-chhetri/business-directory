/**
 * AJAX Filtering for Plugin Directory
 */
(function ($) {
    'use strict';

    $(document).ready(function () {
        const $form = $('#plugin-directory-filter-form');
        const $results = $('#plugin-directory-results');
        const $loader = $('#plugin-directory-loader');

        if (!$form.length) return;

        $form.on('submit', function (e, paged = 1) {
            e.preventDefault();

            // Prepare data
            const formData = new FormData($form[0]);
            formData.append('action', 'plugin_directory_filter');
            formData.append('nonce', plugin_directory_ajax.nonce);
            formData.append('paged', paged);

            // Show loader, hide results
            $results.css('opacity', '0.5');
            $loader.show();

            // Send AJAX
            $.ajax({
                url: plugin_directory_ajax.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    $results.html(response);
                    $results.css('opacity', '1');
                    $loader.hide();

                    // Scroll to top of results
                    $('html, body').animate({
                        scrollTop: $results.offset().top - 100
                    }, 500);
                },
                error: function (err) {
                    console.error('Plugin Directory: AJAX Error', err);
                    $results.css('opacity', '1');
                    $loader.hide();
                }
            });
        });

        // Handle Pagination clicks
        $(document).on('click', '.plugin-directory-pagination a.page-numbers', function (e) {
            e.preventDefault();

            const url = $(this).attr('href');
            const pagedMatch = url.match(/paged=(\d+)/);
            const paged = pagedMatch ? pagedMatch[1] : 1;

            $form.trigger('submit', [paged]);
        });

        // Optional: Trigger on input (debounced)
        let timeout = null;
        $form.find('input').on('keyup', function () {
            clearTimeout(timeout);
            timeout = setTimeout(function () {
                $form.trigger('submit');
            }, 500);
        });
    });

})(jQuery);
