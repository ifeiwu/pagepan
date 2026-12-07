import { default as finder } from '../finder.js';
import createPicture from '../../picture.js';
import PubSub from "pubsub-js";

export default function imgSrc(attrs = {}) {
    const target = attrs.target;
    // 初始化图片管理器
    const picture = createPicture(target);

    // 获取当前图片
    const image = picture.getPicture();

    return finder({
        label: '图片地址',
        placeholder: 'https://domain/*.png or *.jpg',
        height: '35px',
        value: image,
        filetype: 'image',
        update: function (value) {
            if (value) {
                picture.setPicture(value);
            } else {
                picture.removePicture();
                PubSub.publish('event.click.editable', target);
            }
        },
    });
}