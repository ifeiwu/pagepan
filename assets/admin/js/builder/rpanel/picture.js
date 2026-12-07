// <picture> 标签管理
export default function createPicture(target) {
    const $target = $(target);
    const $picture = $target.parent('picture');

    // 获取当前 source
    function getSource() {
        return $picture.find('source').filter(function () {
            return ($(this).attr('media') || '').includes(`${width}px`);
        });
    }

    // 设置响应式图片
    function setPicture(image) {
        if ($picture.length) {
            $picture.find('img').attr({src: image});
        } else if (!$picture.length) {
            // 非 picture 结构直接修改图片地址
            $target.attr('src', image);
        }
    }

    // 获取当前图片
    function getPicture() {
        const $source = getSource();

        if ($source.length) {
            return $source.attr('srcset') || $target.attr('src');
        }

        // 没有对应的 source 时，回退到默认图片
        return $target.attr('src') || $target.attr('srcset') || '';
    }

    // 删除当前图片
    function removePicture() {
        const $source = getSource();

        if ($source.length) {
            $source.remove();
        } else {
            // 默认没有 source 时，使用空白图片占位
            $target.attr('src', '/imgph/bg?w=1000&h=1000&size=0');
            $target.removeAttr('srcset');
        }
    }

    return {
        setPicture,
        getPicture,
        removePicture
    };
}
