jQuery(function ($) { // この中であればWordpressでも「$」が使用可能になる

    var topBtn = $('.pagetop');
    topBtn.hide();

    // ボタンの表示設定
    $(window).scroll(function () {
        if ($(this).scrollTop() > 70) {
            // 指定px以上のスクロールでボタンを表示
            topBtn.fadeIn();
        } else {
            // 画面が指定pxより上ならボタンを非表示
            topBtn.fadeOut();
        }
    });

    // ボタンをクリックしたらスクロールして上に戻る
    topBtn.click(function () {
        $('body,html').animate({
            scrollTop: 0
        }, 300, 'swing');
        return false;
    });

    //ドロワーメニュー
    $("#MenuButton").click(function () {
        // $(".l-drawer-menu").toggleClass("is-show");
        // $(".p-drawer-menu").toggleClass("is-show");
        $(".js-drawer-open").toggleClass("open");
        $(".drawer-menu").toggleClass("open");
        $("html").toggleClass("is-fixed");

    });



    // スムーススクロール (絶対パスのリンク先が現在のページであった場合でも作動)

    $(document).on('click', 'a[href*="#"]', function () {
        let time = 400;
        // ヘッダーが追従（fixed / sticky）の時だけ、高さ分ずらす
        let $header = $('header');
        let header = /fixed|sticky/.test($header.css('position')) ? $header.innerHeight() : 0;
        let target = $(this.hash);
        if (!target.length) return;
        let targetY = target.offset().top - header;
        $('html,body').animate({
            scrollTop: targetY
        }, time, 'swing');
        return false;
    });

    // ハンバーガーメニュー
    $(function () {
        $(".js-hamburger").click(function () {
            $(this).toggleClass("is-open");
            if ($(this).hasClass("is-open")) {
                openDrawer();
            } else {
                closeDrawer();
            }
        });

        // backgroundまたはページ内リンクをクリックで閉じる
        $(".js-drawer a[href]").on("click", function () {
            closeDrawer();
        });

        // resizeイベント
        $(window).on('resize', function () {
            if (window.matchMedia("(min-width: 768px)").matches) {
                closeDrawer();
            }
        });
    });

    function openDrawer() {
        $(".js-drawer").addClass("is-open");
        $(".js-hamburger").addClass("is-open").attr("aria-expanded", "true");
        $("body").addClass("is-fixed");
    }

    function closeDrawer() {
        $(".js-drawer").removeClass("is-open");
        $(".js-hamburger").removeClass("is-open").attr("aria-expanded", "false");
        $("body").removeClass("is-fixed");
    }

    // modal
    $(".js-modal-open").each(function () {
        $(this).on("click", function (e) {
            e.preventDefault();
            var target = $(this).data("target");
            var modal = document.getElementById(target);
            $(modal).fadeIn();
            $("html,body").css("overflow", "hidden");
        });
    });
    $(".js-modal-close").on("click", function () {
        $(".js-modal").fadeOut();
        $("html,body").css("overflow", "initial");
    });

    // OUR BRANDS：SPのみスライダーにする
    const brandsSlider = document.querySelector(".js-brands-slider");
    if (brandsSlider && window.Swiper) {
        const mqPc = window.matchMedia("(min-width: 768px)");
        let swiper = null;

        const toggleSlider = function () {
            if (mqPc.matches && swiper) {
                swiper.destroy(true, true);
                swiper = null;
            } else if (!mqPc.matches && !swiper) {
                swiper = new Swiper(brandsSlider, {
                    slidesPerView: "auto",
                });
            }
        };

        toggleSlider();
        mqPc.addEventListener("change", toggleSlider);
    }

    // ブランドページのPRODUCTS：サムネイル・ドットで切り替わる商品画像スライダー
    document.querySelectorAll(".js-product-slider").forEach(function (slider) {
        if (!window.Swiper) return;

        const productSwiper = new Swiper(slider.querySelector(".js-product-main"), {
            pagination: {
                el: slider.querySelector(".js-product-pagination"),
                clickable: true,
                bulletClass: "products__dot",
                bulletActiveClass: "products__dot--active",
            },
            a11y: {
                paginationBulletMessage: "{{index}}枚目の画像を表示",
            },
        });

        slider.querySelectorAll(".js-product-thumb").forEach(function (thumb, index) {
            thumb.addEventListener("click", function () {
                productSwiper.slideTo(index);
            });
        });
    });

    // フッター上の画像群：マーキー（data-reverseがある行は逆方向に流れる）
    const MARQUEE_SPEED = 5000; // 画像1枚分が流れる時間（ミリ秒）。大きいほどゆっくり
    const mqReduce = window.matchMedia("(prefers-reduced-motion: reduce)");

    document.querySelectorAll(".js-marquee").forEach(function (row) {
        if (!window.Swiper) return;

        const list = row.querySelector(".swiper-wrapper");
        const originals = Array.from(list.children);
        const mqRow = window.matchMedia(row.dataset.media);
        let marquee = null;

        const start = function () {
            // 画面外の画像が遅延読み込みで空白になるのを防ぐ
            originals.forEach(function (img) { img.loading = "eager"; });

            // 大きい画面でも途切れないよう、画面幅の2倍以上になるまで複製する
            const setWidth = originals[0].offsetWidth * originals.length;
            const copies = Math.max(1, Math.ceil((window.screen.width * 2) / setWidth));
            for (let i = 0; i < copies; i++) {
                originals.forEach(function (img) {
                    const clone = img.cloneNode();
                    clone.alt = "";
                    clone.setAttribute("aria-hidden", "true");
                    clone.classList.add("js-marquee-clone");
                    list.appendChild(clone);
                });
            }

            marquee = new Swiper(row, {
                slidesPerView: "auto",
                loop: true,
                speed: MARQUEE_SPEED,
                allowTouchMove: false,
                autoplay: {
                    delay: 0,
                    disableOnInteraction: false,
                    reverseDirection: row.hasAttribute("data-reverse"),
                },
            });
        };

        const stop = function () {
            marquee.destroy(true, true);
            marquee = null;
            list.querySelectorAll(".js-marquee-clone").forEach(function (clone) { clone.remove(); });
        };

        const toggleMarquee = function () {
            const isActive = mqRow.matches && !mqReduce.matches;
            if (isActive && !marquee) start();
            if (!isActive && marquee) stop();
        };

        toggleMarquee();
        mqRow.addEventListener("change", toggleMarquee);
        mqReduce.addEventListener("change", toggleMarquee);
    });
});
