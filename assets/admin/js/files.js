// hugerte 编辑器或自定义选择文件
window.chooseFile = function (name, url) {
	window.parent.postMessage({
		mceAction: 'choose-file',
		action: 'choose-file',
		url: url,
		name: name
	}, location.origin);
}

// 监听历史记录变化（前进、后退）
window.addEventListener('popstate', (event) => {
	const params = new URLSearchParams(window.location.search);
	const curdir = params.get('curdir');
	DataStarHelper.event('#list-container', curdir, 'curdir');
});

// 初始化文件表格勾选
window.initTableCheckAll = function () {
	const listContainer = document.querySelector('#list-container');
	const checkAll = listContainer.querySelector('.check-all');
	const checkboxes = listContainer.querySelectorAll('input[name="paths[]"]');
	const actionBar = listContainer.querySelector('.action-bar');
	const actionBarCount = listContainer.querySelector('.action-bar-count');

	if (checkboxes.length === 0) return;

	// 获取勾选数量
	const getCheckedCount = () => {
		return [...checkboxes].filter(item => item.checked).length;
	};

	// 更新状态
	const update = () => {
		const count = getCheckedCount();

		checkAll.checked = count === checkboxes.length && count > 0;
		checkAll.indeterminate = count > 0 && count < checkboxes.length;

		actionBarCount.textContent = count;

		count > 0 ? sp.actionBar(actionBar).show() : sp.actionBar(actionBar).hide();
	};

	// 全选 / 全不选
	checkAll.addEventListener('change', () => {
		checkboxes.forEach(item => item.checked = checkAll.checked);
		update();
	});

	// 单项选择
	checkboxes.forEach(item => {
		item.addEventListener('change', update);
	});

	// 初始化
	update();
};

// 初始化删除文件夹勾选
window.initDeleteCheckAll = function () {
	const dialog = document.currentScript.closest('dialog');
	const checkAll = dialog.querySelector('.check-all');
	const checkboxes = dialog.querySelectorAll('input[name="paths[]"][type="checkbox"]');

	if (checkboxes.length === 0) return;

	checkAll.checked = false;

	// 全选 / 全不选
	checkAll.addEventListener('change', () => {
		checkboxes.forEach(item => {
			item.checked = checkAll.checked;
		});
	});

	// 单个选项变化时，同步全选状态
	checkboxes.forEach(item => {
		item.addEventListener('change', () => {
			checkAll.checked = [...checkboxes].every(item => item.checked);
			checkAll.indeterminate = [...checkboxes].some(item => item.checked) && !checkAll.checked;
		});
	});
};