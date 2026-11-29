(() => {
  var __getOwnPropNames = Object.getOwnPropertyNames;
  var __esm = (fn, res, err) => function __init() {
    if (err) throw err[0];
    try {
      return fn && (res = (0, fn[__getOwnPropNames(fn)[0]])(fn = 0)), res;
    } catch (e) {
      throw err = [e], e;
    }
  };
  var __commonJS = (cb, mod) => function __require() {
    try {
      return mod || (0, cb[__getOwnPropNames(cb)[0]])((mod = { exports: {} }).exports, mod), mod.exports;
    } catch (e) {
      throw mod = 0, e;
    }
  };

  // node_modules/uppie/dist/index.js
  function uppie(nodes, opts, cb) {
    if (typeof opts === "function") {
      cb = opts;
      opts = {};
    }
    const name = opts.name || "files[]";
    for (const node of nodes instanceof NodeList || Array.isArray(nodes) ? nodes : [nodes]) watch(node, name, cb);
  }
  function watch(node, name, cb) {
    if (node.localName === "input" && node.type === "file") node.addEventListener("change", (e) => {
      const target = e.target;
      if (target.files?.length) arrayApi(target.files, name, cb.bind(null, e));
      else cb(e);
    });
    else {
      const stop = (e) => e.preventDefault();
      node.addEventListener("dragover", stop);
      node.addEventListener("dragenter", stop);
      node.addEventListener("drop", (e) => {
        e.preventDefault();
        const dt = e.dataTransfer;
        if (dt?.items?.[0]?.webkitGetAsEntry()) entriesApi(dt.items, name, cb.bind(null, e));
        else if (dt?.files) arrayApi(dt.files, name, cb.bind(null, e));
        else cb(e);
      });
    }
  }
  function arrayApi(fileList, name, cb) {
    const fd = new FormData();
    const files = [];
    for (const file of fileList) {
      const path = file.webkitRelativePath || file.name;
      fd.append(name, file, path);
      files.push(path);
    }
    cb(fd, files);
  }
  async function readEntries(reader) {
    const acc = [];
    while (true) {
      const entries = await new Promise((resolve) => reader.readEntries(resolve, () => resolve([])));
      if (!entries.length) return acc;
      acc.push(...entries);
    }
  }
  async function entriesApi(items, name, cb) {
    const fd = new FormData();
    const files = [];
    async function walk(entry, path) {
      if (entry.isFile) await new Promise((resolve) => entry.file((file) => {
        fd.append(name, file, path);
        files.push(path);
        resolve();
      }, resolve));
      else if (entry.isDirectory) await Promise.all((await readEntries(entry.createReader())).map((child) => walk(child, `${path}/${child.name}`)));
    }
    const promises = [];
    for (const item of items) {
      const entry = item.webkitGetAsEntry();
      if (entry) promises.push(walk(entry, entry.name));
    }
    await Promise.all(promises);
    cb(fd, files);
  }
  var init_dist = __esm({
    "node_modules/uppie/dist/index.js"() {
    }
  });

  // assets/admin/js/files.js
  var require_files = __commonJS({
    "assets/admin/js/files.js"() {
      init_dist();
      var dropzone = document.querySelector("#dropzone");
      var fileTable = document.querySelector("#file-table");
      var fileList = document.querySelector("#file-list");
      var fileInputs = [...document.querySelectorAll(".choose")];
      var startButton = document.querySelector("#start-upload");
      var clearButton = document.querySelector("#clear-files");
      var queue = /* @__PURE__ */ new Map();
      var uploading = false;
      var started = false;
      function formatSize(size) {
        if (size < 1024) return size + " B";
        if (size < 1024 * 1024) return (size / 1024).toFixed(1) + " KB";
        if (size < 1024 * 1024 * 1024) return (size / 1024 / 1024).toFixed(1) + " MB";
        return (size / 1024 / 1024 / 1024).toFixed(1) + " GB";
      }
      function normalizePath(path) {
        return path.replaceAll("\\", "/").replace(/^\/+/, "");
      }
      function updateView() {
        const hasFiles = queue.size > 0;
        dropzone.classList.toggle("hidden", hasFiles);
        fileTable.classList.toggle("hidden", !hasFiles);
        clearButton.disabled = !hasFiles || uploading;
        startButton.disabled = uploading;
        if (uploading) {
          startButton.textContent = "\u6B63\u5728\u4E0A\u4F20...";
        } else {
          startButton.textContent = started ? "\u7EE7\u7EED\u4E0A\u4F20" : "\u5F00\u59CB\u4E0A\u4F20";
        }
      }
      function createRow(item) {
        const tr = document.createElement("tr");
        tr.className = "table-row";
        const nameCell = document.createElement("td");
        nameCell.className = "table-cell min-w-0";
        const name = document.createElement("div");
        name.className = "truncate";
        name.textContent = item.path;
        name.title = item.path;
        nameCell.append(name);
        const sizeCell = document.createElement("td");
        sizeCell.className = "table-cell whitespace-nowrap";
        sizeCell.textContent = formatSize(item.file.size);
        const statusCell = document.createElement("td");
        statusCell.className = "table-cell";
        const statusText = document.createElement("div");
        statusText.className = "upload-status text-sm";
        statusText.textContent = "\u7B49\u5F85\u4E0A\u4F20";
        const progress = document.createElement("div");
        progress.className = "mt-1 h-1.5 w-full overflow-hidden rounded-full bg-muted hidden";
        const progressBar = document.createElement("div");
        progressBar.className = "h-full w-0 rounded-full bg-primary transition-[width]";
        progress.append(progressBar);
        statusCell.append(statusText, progress);
        const actionCell = document.createElement("td");
        actionCell.className = "table-cell text-right";
        const cancelButton = document.createElement("button");
        cancelButton.type = "button";
        cancelButton.className = "btn btn-ghost";
        cancelButton.textContent = "\u53D6\u6D88";
        cancelButton.addEventListener("click", () => {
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
      function setStatus(item, status, percent = 0) {
        const labels = {
          pending: "\u7B49\u5F85\u4E0A\u4F20",
          uploading: "\u4E0A\u4F20\u4E2D",
          success: "\u4E0A\u4F20\u5B8C\u6210",
          skipped: "\u5DF2\u8DF3\u8FC7",
          error: "\u4E0A\u4F20\u5931\u8D25"
        };
        item.status = status;
        item.statusText.textContent = labels[status];
        if (status === "uploading") {
          item.progress.classList.remove("hidden");
          item.progressBar.style.width = percent + "%";
        } else if (status === "success") {
          item.progress.classList.remove("hidden");
          item.progressBar.style.width = "100%";
          item.progressBar.classList.add("bg-green-500");
        } else if (status === "error") {
          item.progress.classList.remove("hidden");
          item.progressBar.classList.add("bg-destructive");
        } else {
          item.progress.classList.add("hidden");
        }
        item.cancelButton.textContent = status === "uploading" ? "\u53D6\u6D88" : "\u79FB\u9664";
      }
      function addFiles(paths, formData) {
        const files = formData.getAll("files[]");
        paths.forEach((path, index) => {
          const file = files[index];
          if (!file) return;
          path = normalizePath(path);
          const item = {
            id: crypto.randomUUID(),
            path,
            file,
            status: "pending",
            xhr: null
          };
          queue.set(item.id, item);
          createRow(item);
        });
        updateView();
      }
      uppie([dropzone, ...fileInputs], (event, formData, files) => {
        event.stopPropagation();
        addFiles(files, formData);
        if (event.target instanceof HTMLInputElement) {
          event.target.value = "";
        }
      });
      dropzone.addEventListener("dragover", (event) => {
        event.preventDefault();
        dropzone.classList.add("border-primary", "bg-muted/40");
      });
      dropzone.addEventListener("dragleave", () => {
        dropzone.classList.remove("border-primary", "bg-muted/40");
      });
      dropzone.addEventListener("drop", () => {
        dropzone.classList.remove("border-primary", "bg-muted/40");
      });
      clearButton.addEventListener("click", () => {
        if (uploading) return;
        queue.clear();
        fileList.replaceChildren();
        started = false;
        updateView();
      });
      async function checkDuplicates(paths) {
        const response = await fetch("/admin/files/upload/check", {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({ paths })
        });
        if (!response.ok) {
          throw new Error("\u68C0\u67E5\u91CD\u590D\u6587\u4EF6\u5931\u8D25");
        }
        const result = await response.json();
        return new Set(result.duplicates || []);
      }
      function uploadFile(item, overwrite) {
        return new Promise((resolve) => {
          const xhr = new XMLHttpRequest();
          const formData = new FormData();
          item.xhr = xhr;
          formData.append("file", item.file);
          formData.append("path", item.path);
          formData.append("overwrite", overwrite ? "1" : "0");
          setStatus(item, "uploading");
          xhr.upload.addEventListener("progress", (event) => {
            if (!event.lengthComputable) return;
            const percent = Math.round(event.loaded / event.total * 100);
            setStatus(item, "uploading", percent);
          });
          xhr.addEventListener("load", () => {
            item.xhr = null;
            if (xhr.status >= 200 && xhr.status < 300) {
              setStatus(item, "success");
            } else {
              setStatus(item, "error");
            }
            resolve();
          });
          xhr.addEventListener("error", () => {
            item.xhr = null;
            setStatus(item, "error");
            resolve();
          });
          xhr.addEventListener("abort", () => {
            item.xhr = null;
            setStatus(item, "pending");
            resolve();
          });
          xhr.open("POST", "/admin/files/upload");
          xhr.send(formData);
        });
      }
      startButton.addEventListener("click", async () => {
        if (uploading) return;
        let pending = [...queue.values()].filter(
          (item) => item.status === "pending" || item.status === "error"
        );
        if (!pending.length) {
          return;
        }
        uploading = true;
        updateView();
        try {
          const existing = await checkDuplicates(
            pending.map((item) => item.path)
          );
          const groups = /* @__PURE__ */ new Map();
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
            .../* @__PURE__ */ new Set([
              ...existing,
              ...queueDuplicates.map(([path]) => path)
            ])
          ];
          let overwrite = false;
          if (duplicatePaths.length) {
            overwrite = confirm(
              `\u53D1\u73B0 ${duplicatePaths.length} \u4E2A\u91CD\u590D\u6587\u4EF6\u3002

\u70B9\u51FB\u300C\u786E\u5B9A\u300D\u8986\u76D6\u539F\u6587\u4EF6\uFF0C\u70B9\u51FB\u300C\u53D6\u6D88\u300D\u8DF3\u8FC7\u91CD\u590D\u6587\u4EF6\u3002`
            );
          }
          for (const [, items] of queueDuplicates) {
            const keep = overwrite ? items[items.length - 1] : items[0];
            for (const item of items) {
              if (item !== keep) {
                setStatus(item, "skipped");
                item.cancelButton.disabled = true;
              }
            }
          }
          pending = [...queue.values()].filter(
            (item) => item.status === "pending" || item.status === "error"
          );
          for (const item of pending) {
            if (existing.has(item.path) && !overwrite) {
              setStatus(item, "skipped");
              item.cancelButton.disabled = true;
              continue;
            }
            await uploadFile(item, overwrite);
          }
        } catch (error) {
          console.error(error);
          alert(error.message || "\u4E0A\u4F20\u5931\u8D25");
        } finally {
          uploading = false;
          started = true;
          updateView();
        }
      });
      updateView();
    }
  });
  require_files();
})();
