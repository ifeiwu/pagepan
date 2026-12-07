(() => {
  // assets/admin/js/builder/rpanel/picture.js
  function createPicture(target) {
    const $target = $(target);
    const $picture = $target.parent("picture");
    function getSource() {
      return $picture.find("source").filter(function() {
        return ($(this).attr("media") || "").includes(`${width}px`);
      });
    }
    function setPicture(image) {
      if ($picture.length) {
        $picture.find("img").attr({ src: image });
      } else if (!$picture.length) {
        $target.attr("src", image);
      }
    }
    function getPicture() {
      const $source = getSource();
      if ($source.length) {
        return $source.attr("srcset") || $target.attr("src");
      }
      return $target.attr("src") || $target.attr("srcset") || "";
    }
    function removePicture() {
      const $source = getSource();
      if ($source.length) {
        $source.remove();
      } else {
        $target.attr("src", "/imgph/bg?w=1000&h=1000&size=0");
        $target.removeAttr("srcset");
      }
    }
    return {
      setPicture,
      getPicture,
      removePicture
    };
  }
})();
