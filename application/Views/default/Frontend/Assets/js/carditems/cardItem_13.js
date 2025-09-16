"use strict";
document.addEventListener("DOMContentLoaded", function () {
  var t = document.querySelector(".cards-item-wrapper-13"),
    e = document.getElementById("card-13"),
    n = Array.from(e.querySelectorAll(".card-wrapper")),
    i = document.getElementById("prev-card-13"),
    o = document.getElementById("next-card-13"),
    c = e.scrollWidth - 24 * (n.length - 1),
    r = 0,
    s = !1,
    a = !1,
    l = 0,
    d = 0,
    u = n[0].offsetWidth,
    f = function (e) {
      (e = Math.max(0, Math.min(e, n.length - 1))),
        n.forEach(function (t, i) {
          t.classList.toggle("active", i === e),
            t.classList.toggle("final-card", i === n.length - 1 && i === e);
        }),
        (t.scrollLeft = n[e].offsetLeft),
        (r = e),
        (i.disabled = 0 === r),
        (o.disabled = r === n.length - 1),
        h();
    },
    h = function () {
      var e = t.scrollLeft,
        n = t.offsetWidth;
      (i.style.opacity = e <= 0 ? "0" : "0.8"),
        (i.style.visibility = e <= 0 ? "hidden" : "visible"),
        (i.style.transition = "opacity 0.5s ease-in-out"),
        (o.style.opacity = e + n >= c ? "0" : "0.8"),
        (o.style.visibility = e + n >= c ? "hidden" : "visible"),
        (o.style.transition = "opacity 0.5s ease-in-out");
    },
    m = function (e) {
      (s = !0), (a = !1), (l = L(e)), (d = t.scrollLeft);
    },
    v = function () {
      if (s) {
        s = !1;
        var e = Math.round(t.scrollLeft / u);
        f(e);
      }
    },
    y = function (e) {
      if (s) {
        var n = L(e) - l;
        Math.abs(n) > 5 && (a = !0), (t.scrollLeft = d - n);
      }
    },
    L = function (t) {
      return t.type.includes("mouse") ? t.pageX : t.touches[0].clientX;
    };
  e.addEventListener("click", function (t) {
    a && (t.preventDefault(), t.stopImmediatePropagation());
  }),
    i.addEventListener("click", function () {
      r > 0 && f(r - 1);
    }),
    o.addEventListener("click", function () {
      r < n.length - 1 && f(r + 1);
    }),
    ["mousedown", "touchstart"].forEach(function (t) {
      return e.addEventListener(t, m);
    }),
    ["mouseup", "mouseleave", "touchend"].forEach(function (t) {
      return e.addEventListener(t, v);
    }),
    ["mousemove", "touchmove"].forEach(function (t) {
      return e.addEventListener(t, y);
    }),
    f(r);
});
