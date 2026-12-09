export default function (attrs = {}) {
	let {
		isbase64,
		placeholder = 'https://',
		height = '35px',
		name,
		value,
		onInput = () => {
		}
	} = attrs;

	// 创建组件模板
	const $template = $(`
        <div class="field">
            <label class="label"></label>
            <textarea class="textarea text-xs" placeholder="https://"></textarea>
        </div>
    `);

	// 设置组件属性
	$template.attr('setting', name);
	$template.find('.label').text(attrs.label || '');

	// 获取文本域
	const $textarea = $template.find('textarea');

	// 初始化文本域属性和值
	$textarea.attr({
		placeholder,
	}).css('max-height', height);

	if (value && isbase64 === true) {
		value = Base64.decode(value);
	}

	$textarea.val(value || '');

	// 监听输入事件
	$textarea.on('input', function () {
		let value = this.value;

		if (value && isbase64 === true) {
			value = Base64.encode(value);
		}

		onInput(value, this);
	});

	return $template;
};