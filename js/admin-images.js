// 管理画面：繰り返しフィールド（画像・会社情報）。HTMLはfunctions.phpで出力
jQuery(function ($) {
    // メディアの画像を行に反映する
    function setImage($row, image) {
        const sizes = image.sizes || {};
        $row.find("img").attr("src", (sizes.thumbnail || sizes.full || image).url);
        $row.find("input").val(image.id);
    }

    function openMedia(multiple, onSelect) {
        const frame = wp.media({
            title: "画像を選択",
            library: { type: "image" },
            button: { text: "この画像を使う" },
            multiple: multiple,
        });
        frame.on("select", function () {
            onSelect(frame.state().get("selection").toJSON());
        });
        frame.open();
    }

    $(".js-images-list, .js-rows-list").sortable({ handle: ".proximo-images__handle", axis: "y" });

    $(document).on("click", ".js-images-add", function () {
        const $field = $(this).closest(".js-images");
        const template = $field.find("template")[0];
        openMedia("add", function (images) {
            images.forEach(function (image) {
                const $row = $(template.content.firstElementChild.cloneNode(true));
                setImage($row, image);
                $field.find(".js-images-list").append($row);
            });
        });
    });

    // 会社情報：空の行を追加する
    $(document).on("click", ".js-rows-add", function () {
        const $field = $(this).closest(".js-rows");
        const $row = $($field.find("template")[0].content.firstElementChild.cloneNode(true));
        $field.find(".js-rows-list").append($row);
        $row.find("input").trigger("focus");
    });

    $(document).on("click", ".js-images-change", function () {
        const $row = $(this).closest("li");
        openMedia(false, function (images) {
            setImage($row, images[0]);
        });
    });

    $(document).on("click", ".js-images-remove", function () {
        $(this).closest("li").remove();
    });
});
