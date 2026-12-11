(function ($) {
	'use strict';

	$(function () {
		var mediaFrame;
		var nextSocialIndex = $('.stories-author-social-row').length;

		$(document).on('click', '.stories-author-avatar-select', function (event) {
			event.preventDefault();

			if (!mediaFrame) {
				mediaFrame = wp.media({
					title: 'Seleccionar avatar',
					button: { text: 'Usar este avatar' },
					library: { type: 'image' },
					multiple: false
				});

				mediaFrame.on('select', function () {
					var attachment = mediaFrame.state().get('selection').first().toJSON();
					var previewUrl = attachment.sizes && attachment.sizes.thumbnail
						? attachment.sizes.thumbnail.url
						: attachment.url;

					$('#stories-author-avatar-id').val(attachment.id);
					$('.stories-author-avatar-preview-wrap')
						.html($('<img>', {
							src: previewUrl,
							alt: '',
							class: 'stories-author-avatar-preview'
						}))
						.prop('hidden', false);
					$('.stories-author-avatar-select').text('Cambiar avatar');
					$('.stories-author-avatar-remove').prop('hidden', false);
				});
			}

			mediaFrame.open();
		});

		$(document).on('click', '.stories-author-avatar-remove', function (event) {
			event.preventDefault();
			$('#stories-author-avatar-id').val('');
			$('.stories-author-avatar-preview-wrap').empty().prop('hidden', true);
			$('.stories-author-avatar-select').text('Seleccionar avatar');
			$(this).prop('hidden', true);
		});

		$(document).on('click', '.stories-author-social-add', function (event) {
			event.preventDefault();
			var row = $('#stories-author-social-row-template').html().replace(/__INDEX__/g, nextSocialIndex++);
			$('.stories-author-socials').append(row);
		});

		$(document).on('click', '.stories-author-social-remove', function (event) {
			event.preventDefault();
			$(this).closest('.stories-author-social-row').remove();
		});
	});
})(jQuery);
