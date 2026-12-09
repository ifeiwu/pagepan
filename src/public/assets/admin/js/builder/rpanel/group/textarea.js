(() => {
  // assets/admin/js/builder/rpanel/group/textarea.js
  function textarea_default(attrs = {}) {
    let {
      isbase64,
      placeholder = "https://",
      height = "35px",
      name,
      value,
      onInput = () => {
      }
    } = attrs;
    const $template = $(`
        <div class="field">
            <label class="label"></label>
            <textarea class="textarea text-xs" placeholder="https://"></textarea>
        </div>
    `);
    $template.attr("setting", name);
    $template.find(".label").text(attrs.label || "");
    const $textarea = $template.find("textarea");
    $textarea.attr({
      placeholder
    }).css("max-height", height);
    if (value && isbase64 === true) {
      value = Base64.decode(value);
    }
    $textarea.val(value || "");
    $textarea.on("input", function() {
      let value2 = this.value;
      if (value2 && isbase64 === true) {
        value2 = Base64.encode(value2);
      }
      onInput(value2, this);
    });
    return $template;
  }
})();
