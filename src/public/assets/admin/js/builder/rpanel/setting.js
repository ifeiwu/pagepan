(() => {
  // assets/admin/js/builder/rpanel/setting.js
  var queues = /* @__PURE__ */ new WeakMap();
  function save(element, options = {}) {
    const {
      delay = 500,
      url = "/admin/builder/page/setting/save",
      data = {},
      method = "POST",
      onSaved = () => {
      }
    } = options;
    if (!element) return;
    let queue = queues.get(element);
    if (!queue) {
      queue = { timer: null, saving: false, pending: null, saved: null };
      queues.set(element, queue);
    }
    queue.pending = { url, data: { ...data }, method, onSaved };
    clearTimeout(queue.timer);
    queue.timer = setTimeout(function execute() {
      if (queue.saving || !queue.pending) return;
      const current = queue.pending;
      queue.pending = null;
      if (current.data.value === queue.saved) return;
      queue.saving = true;
      $.ajax({
        url: current.url,
        type: current.method,
        data: current.data
      }).done((response) => {
        queue.saved = current.data.value;
        current.onSaved(response, current.data.value);
        if (response.code === 0) {
          iframe.contentWindow.location.reload();
        } else {
          sp.toast.error(response.message, { position: "top-center" });
        }
      }).always(() => {
        queue.saving = false;
        if (queue.pending) execute();
      });
    }, delay);
  }
})();
