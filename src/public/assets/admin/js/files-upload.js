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

  // assets/admin/js/files-upload.js
  var require_files_upload = __commonJS({
    "assets/admin/js/files-upload.js"() {
      init_dist();
      var $UploadContainer = $("#UploadContainer");
      var $dropzone = $UploadContainer.find("#dropzone");
      var $fileTable = $UploadContainer.find("#file-table");
      var $fileList = $UploadContainer.find("#file-list");
      var $start = $UploadContainer.find("#start-upload");
      var $clear = $UploadContainer.find("#clear-files");
      var curdir = $UploadContainer.find('input[name="curdir"]').val();
      var uploadDialog = $UploadContainer.find("#upload-dialog")[0];
      var duplicateDialog = $UploadContainer.find("#duplicate-dialog")[0];
      var duplicateList = $UploadContainer.find("#duplicate-list")[0];
      var API = {
        check: "/admin/files/upload/check",
        upload: "/admin/files/upload/file"
      };
      var MAX_CONCURRENT = 10;
      var items = /* @__PURE__ */ new Map();
      var uploading = false;
      function formatSize(size) {
        if (size < 1024) return size + " B";
        if (size < 1048576) return (size / 1024).toFixed(1) + " KB";
        if (size < 1073741824) return (size / 1048576).toFixed(2) + " MB";
        return (size / 1073741824).toFixed(2) + " GB";
      }
      function render() {
        const empty = items.size === 0;
        $dropzone.prop("hidden", !empty);
        $fileTable.prop("hidden", empty);
        $start.prop("disabled", empty || uploading);
        $clear.prop("disabled", empty);
      }
      function addFiles(paths, formData) {
        if (uploading) return;
        const files = formData.getAll("files[]");
        paths.forEach((path, index) => {
          const file = files[index];
          if (!(file instanceof File)) return;
          if ([...items.values()].some((item2) => item2.path === path)) return;
          const item = {
            id: crypto.randomUUID(),
            path,
            file,
            size: file.size,
            status: "pending",
            xhr: null,
            $row: null
          };
          const $name = $('<td class="table-cell">').text(path).attr("title", path);
          const $size = $('<td class="table-cell">').text(formatSize(file.size));
          const $status = $('<td class="table-cell">').append(
            $('<div class="status-text text-muted-foreground text-xs">').text("\u7B49\u5F85\u4E0A\u4F20"),
            $('<div class="mt-1 h-1.5 w-full overflow-hidden rounded-full bg-muted">').append(
              $('<div class="progress-bar h-full w-0 rounded-full bg-primary transition-all duration-200">')
            )
          );
          const $action = $('<td class="table-cell text-right">').append(
            $('<button type="button" class="btn btn-ghost" data-remove>').text("\u53D6\u6D88")
          );
          const $row = $('<tr class="table-row">').append($name, $size, $status, $action);
          item.$row = $row;
          $row.find("[data-remove]").attr("data-remove", item.id);
          items.set(item.id, item);
          $fileList.append($row);
        });
        render();
      }
      function setStatus(item, status, percent = 0) {
        if (!items.has(item.id)) return;
        item.status = status;
        const labels = {
          pending: "\u7B49\u5F85\u4E0A\u4F20",
          uploading: `\u4E0A\u4F20\u4E2D ${percent}%`,
          success: "\u4E0A\u4F20\u5B8C\u6210",
          skipped: "\u5DF2\u8DF3\u8FC7",
          failed: "\u4E0A\u4F20\u5931\u8D25"
        };
        item.$row.find(".status-text").text(labels[status] || status);
        const $bar = item.$row.find(".progress-bar");
        $bar.css("width", `${percent}%`);
        $bar.removeClass("bg-primary bg-green-500 bg-destructive");
        if (status === "success") {
          $bar.addClass("bg-green-500");
          item.$row.find("[data-remove]").remove();
        } else if (status === "failed") {
          $bar.addClass("bg-destructive");
        } else {
          $bar.addClass("bg-primary");
        }
      }
      function removeFile(id) {
        const item = items.get(id);
        if (!item) return;
        if (item.xhr) item.xhr.abort();
        items.delete(id);
        item.$row.remove();
        render();
      }
      $fileList.on("click", "[data-remove]", function() {
        removeFile($(this).attr("data-remove"));
      });
      $clear.on("click", function() {
        for (const item of items.values()) {
          if (item.xhr) item.xhr.abort();
        }
        items.clear();
        $fileList.empty();
        render();
      });
      var uploadNodes = [
        document.querySelector("#dropzone"),
        ...document.querySelectorAll(".choose")
      ];
      uppie(uploadNodes, (event, formData, paths) => {
        addFiles(paths, formData);
        if (event.type === "change" && event.target instanceof HTMLInputElement) {
          event.target.value = "";
        }
      });
      async function checkDuplicates(list) {
        const response = await fetch(API.check, {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({
            curdir,
            files: list.map((item) => ({
              path: item.path,
              size: item.size
            }))
          })
        });
        const result = await response.json();
        if (!response.ok || result.success === false) {
          throw new Error(result.message || "\u91CD\u590D\u6587\u4EF6\u68C0\u67E5\u5931\u8D25");
        }
        return result.duplicates || [];
      }
      var duplicateChoice = null;
      function confirmDuplicates(duplicates) {
        $(duplicateList).empty();
        duplicates.forEach((item) => {
          const $row = $('<tr class="table-row">').append(
            $('<td class="table-cell">').text(item.path),
            $('<td class="table-cell">').text(formatSize(item.existing_size)),
            $('<td class="table-cell">').text(formatSize(item.incoming_size))
          );
          $(duplicateList).append($row);
        });
        duplicateChoice = null;
        return new Promise((resolve) => {
          duplicateDialog.addEventListener("sp-hidden", () => {
            resolve(duplicateChoice || "cancel");
          }, { once: true });
          sp.dialog(duplicateDialog).show();
        });
      }
      duplicateDialog.addEventListener("click", (event) => {
        const button = event.target.closest("[data-duplicate-choice]");
        if (!button) return;
        duplicateChoice = button.dataset.duplicateChoice;
      }, true);
      function uploadFile(item, overwrite) {
        return new Promise((resolve) => {
          if (!items.has(item.id)) return resolve();
          const xhr = new XMLHttpRequest();
          const formData = new FormData();
          item.xhr = xhr;
          setStatus(item, "uploading");
          formData.append("file", item.file);
          formData.append("path", item.path);
          formData.append("curdir", curdir);
          formData.append("overwrite", overwrite ? "1" : "0");
          xhr.upload.addEventListener("progress", (event) => {
            if (!event.lengthComputable || !items.has(item.id)) return;
            const percent = Math.round(event.loaded / event.total * 100);
            setStatus(item, "uploading", percent);
          });
          xhr.addEventListener("load", () => {
            item.xhr = null;
            if (!items.has(item.id)) return resolve();
            let result = {};
            try {
              result = JSON.parse(xhr.responseText);
            } catch {
            }
            if (xhr.status >= 200 && xhr.status < 300 && result.success !== false) {
              setStatus(item, "success", 100);
            } else {
              setStatus(item, "failed");
              alert(xhr.statusText);
            }
            resolve();
          });
          xhr.addEventListener("error", () => {
            item.xhr = null;
            if (items.has(item.id)) {
              setStatus(item, "failed");
            }
            resolve();
          });
          xhr.addEventListener("abort", () => {
            item.xhr = null;
            resolve();
          });
          xhr.open("POST", API.upload);
          xhr.send(formData);
        });
      }
      async function uploadQueue(list, overwrite) {
        let index = 0;
        async function worker() {
          while (index < list.length) {
            const item = list[index++];
            if (!items.has(item.id)) continue;
            await uploadFile(item, overwrite);
          }
        }
        const count = Math.min(MAX_CONCURRENT, list.length);
        await Promise.all(
          Array.from({ length: count }, () => worker())
        );
      }
      $start.on("click", async function() {
        if (uploading) return;
        const list = [...items.values()].filter(
          (item) => item.status === "pending" || item.status === "failed"
        );
        if (!list.length) return;
        uploading = true;
        render();
        try {
          const duplicates = await checkDuplicates(list);
          let overwrite = false;
          if (duplicates.length) {
            const choice = await confirmDuplicates(duplicates);
            if (choice === "cancel") return;
            overwrite = choice === "overwrite";
            if (!overwrite) {
              const duplicatePaths2 = new Set(duplicates.map((item) => item.path));
              list.forEach((item) => {
                if (duplicatePaths2.has(item.path)) {
                  setStatus(item, "skipped");
                }
              });
            }
          }
          const duplicatePaths = new Set(duplicates.map((item) => item.path));
          const queue = list.filter(
            (item) => items.has(item.id) && (overwrite || !duplicatePaths.has(item.path))
          );
          await uploadQueue(queue, overwrite);
        } catch (error) {
          console.error(error);
          alert(error.message || "\u4E0A\u4F20\u5931\u8D25");
        } finally {
          uploading = false;
          render();
          DataStarHelper.event("#list-container", [], "reload");
        }
      });
      function resetUpload() {
        for (const item of items.values()) {
          if (item.xhr) item.xhr.abort();
        }
        items.clear();
        $fileList.empty();
        $(".choose").val("");
        duplicateChoice = "cancel";
        if (duplicateDialog.open) {
          duplicateDialog.close?.();
        }
        uploading = false;
        render();
      }
      uploadDialog.addEventListener("sp-hidden", (e) => {
        if (e.target !== uploadDialog) return;
        resetUpload();
      });
      render();
    }
  });
  require_files_upload();
})();
