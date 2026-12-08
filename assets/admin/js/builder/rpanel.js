import PubSub from 'pubsub-js'
import * as Action from './rpanel/action/index.js';
import * as Group from './rpanel/group/index.js';

$rpanel = $('.pb-rpanel');

PubSub.subscribe('event.click.block', function (msg, target) {
    $rpanel.find('.card.attributes').empty();

    const $action = $('<ul class="grid grid-cols-6 p-2">');

    $action.append(
        // Action.cloneBlock({target}),
        Action.removeBlock({target})
    )

    $rpanel.find('>.actions').html($action);
});

PubSub.subscribe('event.click.block-php', function (msg, target) {
    const $target = $(target);
    const block_id = $target.data('blockId');
    const $fieldset = $('<div class="field-group">');

    $.get('/admin/builder/page/settings', {'block_id': block_id}, function (res) {
        if (res.code === 0) {
            let block = res.data;
            let setting = block.setting;
            let settings = block.settings;

            for (const key in settings) {
                let _setting = settings[key];
                switch (_setting.type) {
                    case 'finder':
                        console.log(key,setting[key]);
                        $fieldset.append(
                        Group.finder({
                            label: _setting.label,
                            placeholder: 'https://domain/*.png or *.jpg',
                            height: '35px',
                            value: '',
                            filetype: _setting.file,
                            update: function (value) {
                                if (value) {
                                    picture.setPicture(value);
                                } else {
                                    picture.removePicture();
                                    PubSub.publish('event.click.editable', target);
                                }
                            },
                        }));
                        break;
                }
            }
            if (!$fieldset.is(':empty')) {
                console.log($rpanel.find('.card.settings'));
                $rpanel.find('.card.settings').html($('<div class="card-content">').append($fieldset));
            } else {
                $rpanel.find('.card.settings').html('');
            }
        }
    })
});

PubSub.subscribe('event.click.editable', function (msg, target) {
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
    )

    if (!$fieldset.is(':empty')) {
        $rpanel.find('.card.attributes').html($('<div class="card-content">').append($fieldset));
    } else {
        $rpanel.find('.card.attributes').html('');
    }

    $rpanel.find('>.actions').html($action);
});




