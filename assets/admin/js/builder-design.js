import PubSub from 'pubsub-js';
import './builder/layer.js';
import './builder/rpanel.js';

const $iframe = $('#iframe');

$('#publish').on('click', function (e) {
	const $publish = $(this).attr('disabled', true);
	const publish_text = $publish.html();

	$publish.html('<svg class="icon-start animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>发布 ');

	// 设计模式下只保存静态内容块，因为动态内容块修改设置自动保存
	const $blocks = $iframe.contents().find('body>[data-block-type=""]');
	const blocks = [];
	$blocks.each(function () {
		let $block = $(this).clone();
		let id = $block.data('blockId');

		$block.removeAttr('data-block-id');
		$block.removeAttr('data-block-path');
		$block.removeAttr('data-block-type');

		blocks.push({
			'id': id,
			'content': $block[0].outerHTML
		});
	});

	$.post('/admin/builder/page/save-design-blocks', {'page_id': appvar.page.id, 'blocks': blocks}, function (res) {
		if (res.code !== 0) sp.toast.error(res.message, { position: 'top-center' });

		$.post('/admin/builder/publish', {'page_id': appvar.page.id}, function (res) {
			if (res.code !== 0) sp.toast.error(res.message, { position: 'top-center' });

			$.post('/admin/builder/publish/screenshot', {'page_path': res.data.page_path}, function (res) {
				if (res.code !== 0) sp.toast.error(res.message, { position: 'top-center' });
			})
		});

		$publish.attr('disabled', false).html(publish_text);
	});
});

$iframe.on('load', function () {
	const $doc = $(this.contentDocument);
	const $body = $doc.find('body').attr('data-mode', 'design');
	const editableSelector = 'h1,h2,h3,h4,h5,h6,p,a,span,kbd,em,small,big,button,td,th,li,time';
	const clickSelector = 'svg,img';

	// 单击可编辑元素
	$body.on('mousedown', '> [data-block-type] *', function (e) {
		e.stopPropagation();

		if (e.button > 0) return;

		const target = e.target;
		const $target = $(target);

		$body.find('[contenteditable="true"]').removeAttr('contenteditable');
		$body.find('[data-editable]').removeAttr('data-editable');

		if ($target.is(editableSelector)) {
			$target.attr('contenteditable', 'true');
			PubSub.publish('event.click.contenteditable', target);
		}

		if ($target.is(editableSelector) || $target.is(clickSelector)) {
			$target.attr('data-editable', '');
			PubSub.publish('event.click.editable', target);
		}
	});

	// 点击可编辑元素
	$body.on('click', '[data-editable]', function (e) {
		e.preventDefault();
		e.stopPropagation();
	});

	// 点击区块及取消选中
	$body.on('click', '> [data-block-type]', function (e) {
		e.preventDefault();
		e.stopPropagation();

		const $el = $(this);

		$body.find('[data-editable]').removeAttr('data-editable');
		$el.attr('data-editable', '');

		PubSub.publish('event.click.block', this);

		if ($el.is('[data-block-type!=""]')) {
			PubSub.publish('event.click.block-php', this);
		}
	});

	// 点击空白区域取消选中
	$body.on('click', function () {
		$body.find('[data-editable]').removeAttr('data-editable');
	});

	// 手动触发点击元素：$target.trigger('click.target')
	$body.on('click.target', function (e) {
		e.preventDefault();
		e.stopPropagation();

		const target = e.target;
		const $target = $(target);

		$body.find('[data-editable]').removeAttr('data-editable');
		$target.attr('data-editable', '');
	});
});