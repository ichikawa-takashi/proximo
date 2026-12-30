// 管理画面：「スマホだけ改行」「PCだけ改行」ボタン。カーソルの位置に印を入れる
jQuery(function ($) {
    const FIELD = ".acf-input, .js-breaks";

    // 一度もカーソルを置いていない入力欄では、文末に入れる
    $(document).on("focus", "textarea", function () {
        $(this).data("hasCursor", true);
    });

    $(document).on("click", ".js-break", function () {
        const textarea = $(this).closest(FIELD).find("textarea")[0];
        if (!textarea) return;

        const mark = $(this).data("mark");
        const position = $(textarea).data("hasCursor") ? textarea.selectionEnd : textarea.value.length;
        textarea.focus();
        textarea.setSelectionRange(position, position); // 選択中の文字は消さず、その後ろに入れる

        // execCommandなら、Ctrl（⌘）+Zで取り消せる
        if (!document.execCommand("insertText", false, mark)) {
            textarea.setRangeText(mark, position, position, "end");
            $(textarea).trigger("input");
        }
        $(textarea).trigger("change");
    });
});
