import PubSub from 'pubsub-js';
import * as Action from './rpanel/action/index.js';
import * as Group from './rpanel/group/index.js';
import * as Setting from './rpanel/setting.js';

$rpanel = $('.pb-rpanel');

PubSub.subscribe('event.click.block', function (msg, target) {
	$rpanel.find('.card.settings').empty();
	$rpanel.find('.card.attributes').empty();

	const $action = $('<ul class="grid grid-cols-6 p-2">');

	$action.append(
		// Action.cloneBlock({target}),
		Action.removeBlock({target})
	);

	$rpanel.find('>.actions').html($action);
});

PubSub.subscribe('event.click.block-php', function (msg, target) {
	$rpanel.find('.card.attributes').empty();

	const $target = $(target);
	const block_id = $target.data('blockId');
	const $fieldset = $('<div class="field-group">');

	$.get('/admin/builder/page/settings', {'block_id': block_id}, function (res) {
		if (res.code === 0) {
			let block = res.data;
			let block_id = block.id;
			let setting = block.setting;
			let settings = block.settings;

			for (const name in settings) {
				let field = settings[name];
				console.log(field.type);
				switch (field.type) {
					case 'finder':
						$fieldset.append(
							Group.finder({
								label: field.label,
								placeholder: 'https://domain/*.png or *.jpg',
								value: setting[name],
								filetype: field.file,
								onInput: function (value, textarea) {
									Setting.save(textarea, {data: {block_id, name, value}});
								},
							}));
						break;
					case 'textarea':
						$fieldset.append(
							Group.textarea({
								label: field.label,
								value: setting[name],
								onInput: function (value, textarea) {
									Setting.save(textarea, {data: {block_id, name, value}});
								},
							}));
						break;
				}
			}

			if (!$fieldset.is(':empty')) {
				$rpanel.find('.card.settings').html($('<div class="card-content">').append($fieldset));
			} else {
				$rpanel.find('.card.settings').html('');
			}
		}
	});
});

PubSub.subscribe('event.click.editable', function (msg, target) {
	$rpanel.find('.card.settings').empty();

	const $fieldset = $('<div class="field-group">');
	const $action = $('<ul class="grid grid-cols-6 p-2">');
	const tagname = target.tagName.toLocaleUpperCase();

	switch (tagname) {
		case 'A':
			$fieldset.append(
				Group.linkHref({target}),
				Group.linkTarget({target}),
			);
			break;

		case 'IMG':
			$fieldset.append(
				Group.imgSrc({target}),
				Group.imgHref({target}),
			);
			break;

		case 'SVG':
			$fieldset.append(
				Group.svgCode({target}),
				Group.svgHeight({target}),
				Group.svgWidth({target}),
				Group.svgHref({target}),
				// Group.linkTarget({ target }),
			);
			break;

		default:
			$fieldset.empty();
			break;
	}

	$action.append(
		Action.clone({target}),
		Action.remove({target})
	);

	if (!$fieldset.is(':empty')) {
		$rpanel.find('.card.attributes').html($('<div class="card-content">').append($fieldset));
	} else {
		$rpanel.find('.card.attributes').html('');
	}

	$rpanel.find('>.actions').html($action);
});




