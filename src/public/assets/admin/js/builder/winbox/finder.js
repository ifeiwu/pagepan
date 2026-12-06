(() => {
  var __require = /* @__PURE__ */ ((x) => typeof require !== "undefined" ? require : typeof Proxy !== "undefined" ? new Proxy(x, {
    get: (a, b) => (typeof require !== "undefined" ? require : a)[b]
  }) : x)(function(x) {
    if (typeof require !== "undefined") return require.apply(this, arguments);
    throw Error('Dynamic require of "' + x + '" is not supported');
  });

  // assets/admin/js/builder/winbox/finder.js
  function open(url, title, callback) {
    __require(["winbox"], function() {
      WinBox.stack().forEach((winbox2) => winbox2.close());
      let winbox = new WinBox(title, {
        url,
        x: "center",
        y: "center",
        width: "80%",
        minwidth: "900px",
        maxwidth: "1400px",
        height: "90%",
        border: 6,
        background: "#000",
        overflow: true,
        class: [
          "no-full",
          "no-max",
          "no-min"
          /*, 'footbar'*/
        ],
        oncreate() {
          $(this.body).append('<div class="wb-loading">\u9875\u9762\u52A0\u8F7D\u4E2D...</div>');
        },
        onload() {
          const handler = (e) => {
            if (e.origin !== location.origin || e.data?.action !== "choose-file") return;
            window.removeEventListener("message", handler);
            callback(e.data.url);
            winbox.close();
          };
          window.addEventListener("message", handler);
        },
        onclose() {
          winbox.setUrl("about:blank");
        }
      });
    });
  }
})();
