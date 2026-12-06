import { uppie } from 'uppie';

// DOM
const $UploadContainer = $('#UploadContainer');
const $dropzone = $UploadContainer.find('#dropzone');
const $fileTable = $UploadContainer.find('#file-table');
const $fileList = $UploadContainer.find('#file-list');
const $start = $UploadContainer.find('#start-upload');
const $clear = $UploadContainer.find('#clear-files');

const curdir = $UploadContainer.find('input[name="curdir"]').val();

const uploadDialog = $UploadContainer.find('#upload-dialog')[0]
const duplicateDialog = $UploadContainer.find('#duplicate-dialog')[0];
const duplicateList = $UploadContainer.find('#duplicate-list')[0];

// 接口
const API = {
	check: '/admin/files/upload/check',
	upload: '/admin/files/upload/file'
};

// 配置
const MAX_CONCURRENT = 10;

// 文件集合
const items = new Map();

let uploading = false;

// 格式化文件大小
function formatSize(size) {
	if (size < 1024) return size + ' B';
	if (size < 1048576) return (size / 1024).toFixed(1) + ' KB';
	if (size < 1073741824) return (size / 1048576).toFixed(2) + ' MB';
	return (size / 1073741824).toFixed(2) + ' GB';
}

// 更新界面
function render() {
	const empty = items.size === 0;

	$dropzone.prop('hidden', !empty);
	$fileTable.prop('hidden', empty);

	$start.prop('disabled', empty || uploading);
	$clear.prop('disabled', empty);
}

// 添加文件
function addFiles(paths, formData) {
	if (uploading) return;

	const files = formData.getAll('files[]');

	paths.forEach((path, index) => {
		const file = files[index];

		if (!(file instanceof File)) return;

		// 同一路径不重复添加
		if ([...items.values()].some(item => item.path === path)) return;

		const item = {
			id: crypto.randomUUID(),
			path,
			file,
			size: file.size,
			status: 'pending',
			xhr: null,
			$row: null
		};

		// 文件名称
		const $name = $('<td class="table-cell">').text(path).attr('title', path);

		// 文件大小
		const $size = $('<td class="table-cell">').text(formatSize(file.size));

		// 上传状态
		const $status = $('<td class="table-cell">').append(
			$('<div class="status-text text-muted-foreground text-xs">').text('等待上传'),
			$('<div class="mt-1 h-1.5 w-full overflow-hidden rounded-full bg-muted">').append(
				$('<div class="progress-bar h-full w-0 rounded-full bg-primary transition-all duration-200">')
			)
		);

		// 操作
		const $action = $('<td class="table-cell text-right">').append(
			$('<button type="button" class="btn btn-ghost" data-remove>').text('取消')
		);

		const $row = $('<tr class="table-row">').append($name, $size, $status, $action);

		item.$row = $row;
		$row.find('[data-remove]').attr('data-remove', item.id);

		items.set(item.id, item);
		$fileList.append($row);
	});

	render();
}

// 更新文件状态
function setStatus(item, status, percent = 0) {
	if (!items.has(item.id)) return;

	item.status = status;

	const labels = {
		pending: '等待上传',
		uploading: `上传中 ${percent}%`,
		success: '上传完成',
		skipped: '已跳过',
		failed: '上传失败'
	};

	item.$row.find('.status-text').text(labels[status] || status);

	const $bar = item.$row.find('.progress-bar');

	$bar.css('width', `${percent}%`);
	$bar.removeClass('bg-primary bg-green-500 bg-destructive');

	if (status === 'success') {
		$bar.addClass('bg-green-500');
		// 上传成功后隐藏取消按钮
		item.$row.find('[data-remove]').remove();
	} else if (status === 'failed') {
		$bar.addClass('bg-destructive');
	} else {
		$bar.addClass('bg-primary');
	}
}

// 删除单个文件
function removeFile(id) {
	const item = items.get(id);
	if (!item) return;

	if (item.xhr) item.xhr.abort();

	items.delete(id);
	item.$row.remove();

	render();
}

// 取消单个文件
$fileList.on('click', '[data-remove]', function () {
	removeFile($(this).attr('data-remove'));
});

// 清空列表
$clear.on('click', function () {
	for (const item of items.values()) {
		if (item.xhr) item.xhr.abort();
	}

	items.clear();
	$fileList.empty();

	render();
});

// Uppie：拖放区域、选择文件、选择文件夹
const uploadNodes = [
	document.querySelector('#dropzone'),
	...document.querySelectorAll('.choose')
];

uppie(uploadNodes, (event, formData, paths) => {
	addFiles(paths, formData);

	// 清空 input，允许再次选择相同文件
	if (event.type === 'change' && event.target instanceof HTMLInputElement) {
		event.target.value = '';
	}
});

// 检查重复文件
async function checkDuplicates(list) {
	const response = await fetch(API.check, {
		method: 'POST',
		headers: {
			'Content-Type': 'application/json'
		},
		body: JSON.stringify({
			curdir: curdir,
			files: list.map(item => ({
				path: item.path,
				size: item.size
			}))
		})
	});

	const result = await response.json();

	if (!response.ok || result.success === false) {
		throw new Error(result.message || '重复文件检查失败');
	}

	return result.duplicates || [];
}

// 重复文件弹窗选择结果
let duplicateChoice = null;

// 显示重复文件弹窗
function confirmDuplicates(duplicates) {
	$(duplicateList).empty();

	duplicates.forEach(item => {
		const $row = $('<tr class="table-row">').append(
			$('<td class="table-cell">').text(item.path),
			$('<td class="table-cell">').text(formatSize(item.existing_size)),
			$('<td class="table-cell">').text(formatSize(item.incoming_size))
		);

		$(duplicateList).append($row);
	});

	duplicateChoice = null;

	return new Promise(resolve => {
		// 弹窗关闭后返回用户选择
		duplicateDialog.addEventListener('sp-hidden', () => {
			resolve(duplicateChoice || 'cancel');
		}, { once: true });

		// 使用 Starting Point UI 打开
		sp.dialog(duplicateDialog).show();
	});
}

// 捕获按钮点击，记录用户选择
duplicateDialog.addEventListener('click', event => {
	const button = event.target.closest('[data-duplicate-choice]');
	if (!button) return;

	duplicateChoice = button.dataset.duplicateChoice;
}, true);

// 上传单个文件
function uploadFile(item, overwrite) {
	return new Promise(resolve => {
		if (!items.has(item.id)) return resolve();

		const xhr = new XMLHttpRequest();
		const formData = new FormData();

		item.xhr = xhr;

		setStatus(item, 'uploading');

		formData.append('file', item.file);
		formData.append('path', item.path);
		formData.append('curdir', curdir);
		formData.append('overwrite', overwrite ? '1' : '0');

		// 上传进度
		xhr.upload.addEventListener('progress', event => {
			if (!event.lengthComputable || !items.has(item.id)) return;

			const percent = Math.round(event.loaded / event.total * 100);
			setStatus(item, 'uploading', percent);
		});

		// 上传完成
		xhr.addEventListener('load', () => {
			item.xhr = null;

			if (!items.has(item.id)) return resolve();

			let result = {};

			try {
				result = JSON.parse(xhr.responseText);
			} catch {}

			if (xhr.status >= 200 && xhr.status < 300 && result.success !== false) {
				setStatus(item, 'success', 100);
			} else {
				setStatus(item, 'failed');
				alert(xhr.statusText);
			}

			resolve();
		});

		// 网络错误
		xhr.addEventListener('error', () => {
			item.xhr = null;

			if (items.has(item.id)) {
				setStatus(item, 'failed');
			}

			resolve();
		});

		// 取消上传
		xhr.addEventListener('abort', () => {
			item.xhr = null;
			resolve();
		});

		xhr.open('POST', API.upload);
		xhr.send(formData);
	});
}

// 并发上传队列
async function uploadQueue(list, overwrite) {
	let index = 0;

	async function worker() {
		while (index < list.length) {
			const item = list[index++];

			// 已删除的文件不再上传
			if (!items.has(item.id)) continue;

			await uploadFile(item, overwrite);
		}
	}

	const count = Math.min(MAX_CONCURRENT, list.length);

	await Promise.all(
		Array.from({ length: count }, () => worker())
	);
}

// 开始上传
$start.on('click', async function () {
	if (uploading) return;

	const list = [...items.values()].filter(item =>
		item.status === 'pending' || item.status === 'failed'
	);

	if (!list.length) return;

	uploading = true;
	render();

	try {
		// 1. 检查重复文件
		const duplicates = await checkDuplicates(list);

		let overwrite = false;

		if (duplicates.length) {
			// 2. 显示重复文件弹窗
			const choice = await confirmDuplicates(duplicates);

			// 取消上传
			if (choice === 'cancel') return;

			overwrite = choice === 'overwrite';

			// 3. 跳过重复文件
			if (!overwrite) {
				const duplicatePaths = new Set(duplicates.map(item => item.path));

				list.forEach(item => {
					if (duplicatePaths.has(item.path)) {
						setStatus(item, 'skipped');
					}
				});
			}
		}

		// 4. 筛选上传队列
		const duplicatePaths = new Set(duplicates.map(item => item.path));

		const queue = list.filter(item =>
			items.has(item.id) &&
			(overwrite || !duplicatePaths.has(item.path))
		);

		// 5. 开始上传，最多并发 10 个
		await uploadQueue(queue, overwrite);

	} catch (error) {
		console.error(error);
		alert(error.message || '上传失败');
	} finally {
		uploading = false;
		render();

		DataStarHelper.event('#list-container', [], 'reload')
	}
});

// 重置上传
function resetUpload() {
	// 取消所有正在上传的文件
	for (const item of items.values()) {
		if (item.xhr) item.xhr.abort();
	}

	// 清空文件集合和列表
	items.clear();
	$fileList.empty();

	// 重置文件选择框
	$('.choose').val('');

	// 重置重复文件选择
	duplicateChoice = 'cancel';

	// 关闭重复文件弹窗
	if (duplicateDialog.open) {
		duplicateDialog.close?.();
	}

	// 重置上传状态
	uploading = false;

	render();
}

// 点击关闭上传弹窗
uploadDialog.addEventListener("sp-hidden", (e) => {
	if (e.target !== uploadDialog) return;

	resetUpload()
});

// 初始化
render();
