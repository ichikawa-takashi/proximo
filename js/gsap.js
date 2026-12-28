// フェードアップ
// ちらつき防止のため、jQueryの準備完了を待たずにすぐ実行する（script.jsには移さない）
(function () {
  // フェードアップ：画面に入ったら1回だけ下から浮き上がらせる
  const fadeUps = document.querySelectorAll(".js-fade-up");
  if (window.IntersectionObserver && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    const fadeObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("fade-up--show");
        fadeObserver.unobserve(entry.target);
      });
    }, { rootMargin: "0px 0px -10% 0px" });

    fadeUps.forEach(function (el) {
      fadeObserver.observe(el);
    });
    window.isFadeReady = true;
  }
})();

// ABOUT US：1枚目を表示しておき、スクロールに合わせて2枚目・3枚目を下から重ねる
(function () {
  const stack = document.querySelector(".js-stack");
  if (!stack || !window.gsap || !window.ScrollTrigger) return;

  gsap.registerPlugin(ScrollTrigger);

  const cards = gsap.utils.toArray(".js-stack-card", stack).slice(1);

  // 「視差効果を減らす」設定の場合は、重なった完成状態のまま表示する
  gsap.matchMedia().add("(prefers-reduced-motion: no-preference)", function () {
    const timeline = gsap.timeline({
      defaults: { ease: "none", duration: 1 },
      scrollTrigger: {
        trigger: stack,
        start: "top 75%",
        end: "center center",
        scrub: 0.5,
        invalidateOnRefresh: true,
      },
    });

    // セクションの下端より外（overflowで見えない位置）から重ねる
    cards.forEach(function (card) {
      timeline.from(card, {
        y: function () {
          const section = stack.closest(".about");
          return section.getBoundingClientRect().bottom - stack.getBoundingClientRect().top;
        },
      });
    });

    stack.classList.add("is-ready");
  });
})();
