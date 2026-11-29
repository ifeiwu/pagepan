import {uppie} from 'uppie';

// DOM
const dropzone = document.querySelector('#dropzone');
const fileTable = document.querySelector('#file-table');
const fileList = document.querySelector('#file-list');
const fileInputs = [...document.querySelectorAll('.choose')];
const startButton = document.querySelector('#start-upload');
const clearButton = document.querySelector('#clear-files');

// 上传队列
const queue = new Map();

let uploading = false;
let started = false;

// 格式化文件大小
function formatSize(size) {
	if (size < 1024) return size + ' B';
	if (size < 1024 * 1024) return (size / 1024).toFixed(1) + ' KB';
	if (size < 1024 * 1024 * 1024) return (size / 1024 / 1024).toFixed(1) + ' MB';
	return (size / 1024 / 1024 / 1024).toFixed(1) + ' GB';
}

// 统一文件相对路径
function normalizePath(path) {
	return path.replaceAll('\\', '/').replace(/^\/+/, '');
}

// 更新界面显示
function updateView() {
	const hasFiles = queue.size > 0;

	dropzone.classList.toggle('hidden', hasFiles);
	fileTable.classList.toggle('hidden', !hasFiles);

	clearButton.disabled = !hasFiles || uploading;
	startButton.disabled = uploading;

	if (uploading) {
		startButton.textContent = '正在上传...';
	} else {
		startButton.textContent = started ? '继续上传' : '开始上传';
	}
}

// 创建文件列表行
function createRow(item) {
	const tr = document.createElement('tr');
	tr.className = 'table-row';

	const nameCell = document.createElement('td');
	nameCell.className = 'table-cell min-w-0';

	const name = document.createElement('div');
	name.className = 'truncate';
	name.textContent = item.path;
	name.title = item.path;

	nameCell.append(name);

	const sizeCell = document.createElement('td');
	sizeCell.className = 'table-cell whitespace-nowrap';
	sizeCell.textContent = formatSize(item.file.size);

	const statusCell = document.createElement('td');
	statusCell.className = 'table-cell';

	const statusText = document.createElement('div');
	statusText.className = 'upload-status text-sm';
	statusText.textContent = '等待上传';

	const progress = document.createElement('div');
	progress.className = 'mt-1 h-1.5 w-full overflow-hidden rounded-full bg-muted hidden';

	const progressBar = document.createElement('div');
	progressBar.className = 'h-full w-0 rounded-full bg-primary transition-[width]';
	progress.append(progressBar);

	statusCell.append(statusText, progress);

	const actionCell = document.createElement('td');
	actionCell.className = 'table-cell text-right';

	const cancelButton = document.createElement('button');
	cancelButton.type = 'button';
	cancelButton.className = 'btn btn-ghost';
	cancelButton.textContent = '取消';

	cancelButton.addEventListener('click', () => {
		if (item.xhr) {
			item.xhr.abort();
		}

		queue.delete(item.id);
		tr.remove();
		updateView();
	});

	actionCell.append(cancelButton);

	tr.append(nameCell, sizeCell, statusCell, actionCell);
	fileList.append(tr);

	item.row = tr;
	item.statusText = statusText;
	item.progress = progress;
	item.progressBar = progressBar;
	item.cancelButton = cancelButton;
}

// 更新单个文件状态
function setStatus(item, status, percent = 0) {
	const labels = {
		pending: '等待上传',
		uploading: '上传中',
		success: '上传完成',
		skipped: '已跳过',
		error: '上传失败'
	};

	item.status = status;
	item.statusText.textContent = labels[status];

	if (status === 'uploading') {
		item.progress.classList.remove('hidden');
		item.progressBar.style.width = percent + '%';
	} else if (status === 'success') {
		item.progress.classList.remove('hidden');
		item.progressBar.style.width = '100%';
		item.progressBar.classList.add('bg-green-500');
	} else if (status === 'error') {
		item.progress.classList.remove('hidden');
		item.progressBar.classList.add('bg-destructive');
	} else {
		item.progress.classList.add('hidden');
	}

	item.cancelButton.textContent =
		status === 'uploading' ? '取消' : '移除';
}

// 添加文件到队列
function addFiles(paths, formData) {
	const files = formData.getAll('files[]');

	paths.forEach((path, index) => {
		const file = files[index];
		if (!file) return;

		path = normalizePath(path);

		const item = {
			id: crypto.randomUUID(),
			path,
			file,
			status: 'pending',
			xhr: null
		};

		queue.set(item.id, item);
		createRow(item);
	});

	updateView();
}

// Uppie：同时监听拖放区域和文件选择框
uppie([dropzone, ...fileInputs], (event, formData, files) => {
	event.stopPropagation();

	addFiles(files, formData);

	// 允许再次选择相同文件
	if (event.target instanceof HTMLInputElement) {
		event.target.value = '';
	}
});

// 拖放区域样式
dropzone.addEventListener('dragover', event => {
	event.preventDefault();
	dropzone.classList.add('border-primary', 'bg-muted/40');
});

dropzone.addEventListener('dragleave', () => {
	dropzone.classList.remove('border-primary', 'bg-muted/40');
});

dropzone.addEventListener('drop', () => {
	dropzone.classList.remove('border-primary', 'bg-muted/40');
});

// 清空文件列表
clearButton.addEventListener('click', () => {
	if (uploading) return;

	queue.clear();
	fileList.replaceChildren();

	started = false;
	updateView();
});

// 检查服务器上是否已存在文件
async function checkDuplicates(paths) {
	const response = await fetch('/admin/files/upload/check', {
		method: 'POST',
		headers: {
			'Content-Type': 'application/json'
		},
		body: JSON.stringify({paths})
	});

	if (!response.ok) {
		throw new Error('检查重复文件失败');
	}

	const result = await response.json();

	return new Set(result.duplicates || []);
}

// XHR 单文件上传
function uploadFile(item, overwrite) {
	return new Promise(resolve => {
		const xhr = new XMLHttpRequest();
		const formData = new FormData();

		item.xhr = xhr;

		formData.append('file', item.file);
		formData.append('path', item.path);
		formData.append('overwrite', overwrite ? '1' : '0');

		setStatus(item, 'uploading');

		xhr.upload.addEventListener('progress', event => {
			if (!event.lengthComputable) return;

			const percent = Math.round(event.loaded / event.total * 100);
			setStatus(item, 'uploading', percent);
		});

		xhr.addEventListener('load', () => {
			item.xhr = null;

			if (xhr.status >= 200 && xhr.status < 300) {
				setStatus(item, 'success');
			} else {
				setStatus(item, 'error');
			}

			resolve();
		});

		xhr.addEventListener('error', () => {
			item.xhr = null;
			setStatus(item, 'error');
			resolve();
		});

		xhr.addEventListener('abort', () => {
			item.xhr = null;
			setStatus(item, 'pending');
			resolve();
		});

		xhr.open('POST', '/admin/files/upload');
		xhr.send(formData);
	});
}

// 开始上传
startButton.addEventListener('click', async () => {
	if (uploading) return;

	let pending = [...queue.values()].filter(
		item => item.status === 'pending' || item.status === 'error'
	);

	if (!pending.length) {
		return;
	}

	uploading = true;
	updateView();

	try {
		// 检查服务器上的重复文件
		const existing = await checkDuplicates(
			pending.map(item => item.path)
		);

		// 检查当前队列中路径重复的文件
		const groups = new Map();

		for (const item of pending) {
			if (!groups.has(item.path)) {
				groups.set(item.path, []);
			}

			groups.get(item.path).push(item);
		}

		const queueDuplicates = [...groups.entries()].filter(
			([path, items]) => items.length > 1
		);

		const duplicatePaths = [
			...new Set([
				...existing,
				...queueDuplicates.map(([path]) => path)
			])
		];

		let overwrite = false;

		if (duplicatePaths.length) {
			overwrite = confirm(
				`发现 ${duplicatePaths.length} 个重复文件。\n\n` +
				'点击「确定」覆盖原文件，点击「取消」跳过重复文件。'
			);
		}

		// 处理队列中重复的文件
		for (const [, items] of queueDuplicates) {
			const keep = overwrite
				? items[items.length - 1]
				: items[0];

			for (const item of items) {
				if (item !== keep) {
					setStatus(item, 'skipped');
					item.cancelButton.disabled = true;
				}
			}
		}

		// 上传文件
		pending = [...queue.values()].filter(
			item => item.status === 'pending' || item.status === 'error'
		);

		for (const item of pending) {
			// 服务器上已存在，选择跳过
			if (existing.has(item.path) && !overwrite) {
				setStatus(item, 'skipped');
				item.cancelButton.disabled = true;
				continue;
			}

			await uploadFile(item, overwrite);
		}

	} catch (error) {
		console.error(error);
		alert(error.message || '上传失败');
	} finally {
		uploading = false;
		started = true;
		updateView();
	}
});

// 初始化
updateView();
