(() => {
  var __getOwnPropNames = Object.getOwnPropertyNames;
  var __commonJS = (cb, mod) => function __require() {
    try {
      return mod || (0, cb[__getOwnPropNames(cb)[0]])((mod = { exports: {} }).exports, mod), mod.exports;
    } catch (e) {
      throw mod = 0, e;
    }
  };

  // assets/admin/js/files.js
  var require_files = __commonJS({
    "assets/admin/js/files.js"() {
      window.addEventListener("popstate", (event) => {
        const params = new URLSearchParams(window.location.search);
        const curdir = params.get("curdir");
        DataStarHelper.event("#table", curdir, "curdir");
      });
      window.initTableCheckAll = function() {
        const formTable = document.querySelector("#form-table");
        const checkAll = formTable.querySelector(".check-all");
        const checkboxes = formTable.querySelectorAll('input[name="paths[]"]');
        const actionBar = formTable.querySelector(".action-bar");
        const actionBarCount = formTable.querySelector(".action-bar-count");
        const getCheckedCount = () => {
          return [...checkboxes].filter((item) => item.checked).length;
        };
        const update = () => {
          const count = getCheckedCount();
          checkAll.checked = count === checkboxes.length && count > 0;
          checkAll.indeterminate = count > 0 && count < checkboxes.length;
          actionBarCount.textContent = count;
          count > 0 ? sp.actionBar(actionBar).show() : sp.actionBar(actionBar).hide();
        };
        checkAll.addEventListener("change", () => {
          checkboxes.forEach((item) => item.checked = checkAll.checked);
          update();
        });
        checkboxes.forEach((item) => {
          item.addEventListener("change", update);
        });
        update();
      };
      window.initDeleteCheckAll = function() {
        const dialog = document.currentScript.closest("dialog");
        const checkAll = dialog.querySelector(".check-all");
        if (checkAll) {
          const checkboxes = dialog.querySelectorAll('input[name="paths[]"][type="checkbox"]');
          checkAll.checked = false;
          checkAll.addEventListener("change", () => {
            checkboxes.forEach((item) => {
              item.checked = checkAll.checked;
            });
          });
          checkboxes.forEach((item) => {
            item.addEventListener("change", () => {
              checkAll.checked = [...checkboxes].every((item2) => item2.checked);
              checkAll.indeterminate = [...checkboxes].some((item2) => item2.checked) && !checkAll.checked;
            });
          });
        }
      };
    }
  });
  require_files();
})();
