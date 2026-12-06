export function open(url, title, callback) {
    require(['winbox'], function () {
		// 删除已经打开的窗口
		WinBox.stack().forEach(winbox => winbox.close());

		let winbox = new WinBox(title, {
			url,
			x: 'center',
			y: 'center',
			width: '80%',
			minwidth: '900px',
			maxwidth: '1400px',
			height: '90%',
			border: 6,
			background: '#000',
			overflow: true,
			class: ['no-full', 'no-max', 'no-min'/*, 'footbar'*/],

			oncreate() {
				$(this.body).append('<div class="wb-loading">页面加载中...</div>');
			},

			onload() {
				const handler = (e) => {
					if (e.origin !== location.origin || e.data?.action !== 'choose-file') return;

					window.removeEventListener('message', handler);

					callback(e.data.url);
					winbox.close();
				};

				// 接收子页面返回的文件
				window.addEventListener('message', handler);
			},

			onclose() {
				winbox.setUrl('about:blank');
			}
		});
    });
}