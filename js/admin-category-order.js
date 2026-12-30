// 管理画面のカテゴリー一覧：ドラッグで並べ替えたら、すぐに保存する
jQuery(function ($) {
    const $list = $("#the-list");
    const $status = $('<p class="proximo-order-status" role="status">左端のアイコンをドラッグすると、TOPページのOUR BRANDSの順番を変えられます。</p>');
    $list.closest("table").before($status);

    $list.sortable({
        items: "> tr.level-0",
        handle: ".proximo-order-handle",
        axis: "y",
        // ドラッグ中に列の幅が縮まないようにする
        helper: function (event, $row) {
            $row.children().each(function () {
                $(this).width($(this).width());
            });
            return $row;
        },
        update: function () {
            const ids = $list.children("tr.level-0").map(function () {
                return this.id.replace("tag-", "");
            }).get();

            $list.sortable("disable");
            $status.text("保存中…");
            $.post(window.ajaxurl, {
                action: "proximo_sort_categories",
                nonce: window.proximoCategoryOrder.nonce,
                ids: ids,
            }).done(function () {
                $status.text("並び順を保存しました。");
            }).fail(function () {
                $list.sortable("cancel");
                $status.text("保存できませんでした。ページを再読み込みして、もう一度お試しください。");
            }).always(function () {
                $list.sortable("enable");
            });
        },
    });
});
