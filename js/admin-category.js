// 管理画面の投稿一覧：カテゴリーのプルダウンを変更したら、すぐに保存する
jQuery(function ($) {
    // 失敗時に戻せるよう、変更前の値を覚えておく
    $(document).on("focus", ".js-category-select", function () {
        $(this).data("previous", this.value);
    });

    $(document).on("change", ".js-category-select", function () {
        const $select = $(this);
        const $status = $select.next(".proximo-category-status");
        const postId = $select.data("post");
        const value = this.value;

        $select.prop("disabled", true);
        $status.text("保存中…");

        $.post(window.ajaxurl, {
            action: "proximo_set_category",
            post_id: postId,
            term_id: value,
            nonce: $select.data("nonce"),
        }).done(function () {
            $select.data("previous", value);
            $select.find("option:disabled").remove();
            // クイック編集を開いた時に、変更前のカテゴリーへ戻らないようにする
            $("#category_" + postId).text(value);
            $status.text("保存しました");
            setTimeout(function () { $status.text(""); }, 2000);
        }).fail(function () {
            $select.val($select.data("previous") || "");
            $status.text("保存できませんでした");
        }).always(function () {
            $select.prop("disabled", false);
        });
    });
});
