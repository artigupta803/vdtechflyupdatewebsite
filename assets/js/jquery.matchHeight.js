!(function (t) {
  "use strict";
  "function" == typeof define && define.amd
    ? define(["jquery"], t)
    : "undefined" != typeof module && module.exports
    ? (module.exports = t(require("jquery")))
    : t(jQuery);
})(function (t) {
  function e(t) {
    return parseFloat(t) || 0;
  }
  function o(o) {
    o = t(o);
    var n = null,
      a = [];
    return (
      o.each(function () {
        var o = t(this),
          i = o.offset().top - e(o.css("margin-top")),
          r = 0 < a.length ? a[a.length - 1] : null;
        null !== r && Math.floor(Math.abs(n - i)) <= 1
          ? (a[a.length - 1] = r.add(o))
          : a.push(o),
          (n = i);
      }),
      a
    );
  }
  function n(e) {
    var o = { byRow: !0, property: "height", target: null, remove: !1 };
    return "object" == typeof e
      ? t.extend(o, e)
      : ("boolean" == typeof e
          ? (o.byRow = e)
          : "remove" === e && (o.remove = !0),
        o);
  }
  var a = -1,
    i = -1,
    r = (t.fn.matchHeight = function (e) {
      if ((e = n(e)).remove) {
        var o = this;
        return (
          this.css(e.property, ""),
          t.each(r._groups, function (t, e) {
            e.elements = e.elements.not(o);
          }),
          this
        );
      }
      return (
        (this.length <= 1 && !e.target) ||
          (r._groups.push({ elements: this, options: e }), r._apply(this, e)),
        this
      );
    });
  function s(e) {
    r._beforeUpdate && r._beforeUpdate(e, r._groups),
      t.each(r._groups, function () {
        r._apply(this.elements, this.options);
      }),
      r._afterUpdate && r._afterUpdate(e, r._groups);
  }
  (r.version = "master"),
    (r._groups = []),
    (r._throttle = 80),
    (r._maintainScroll = !1),
    (r._beforeUpdate = null),
    (r._afterUpdate = null),
    (r._rows = o),
    (r._parse = e),
    (r._parseOptions = n),
    (r._apply = function (a, i) {
      var s = n(i),
        l = t(a),
        c = [l],
        h = t(window).scrollTop();
      i = t("html").outerHeight(!0);
      return (
        (a = l.parents().filter(":hidden")).each(function () {
          var e = t(this);
          e.data("style-cache", e.attr("style"));
        }),
        a.css("display", "block"),
        s.byRow &&
          !s.target &&
          (l.each(function () {
            var e = t(this),
              o = e.css("display");
            "inline-block" !== o &&
              "flex" !== o &&
              "inline-flex" !== o &&
              (o = "block"),
              e.data("style-cache", e.attr("style")),
              e.css({
                display: o,
                "padding-top": "0",
                "padding-bottom": "0",
                "margin-top": "0",
                "margin-bottom": "0",
                "border-top-width": "0",
                "border-bottom-width": "0",
                height: "100px",
                overflow: "hidden",
              });
          }),
          (c = o(l)),
          l.each(function () {
            var e = t(this);
            e.attr("style", e.data("style-cache") || "");
          })),
        t.each(c, function (o, n) {
          n = t(n);
          var a = 0;
          if (s.target) a = s.target.outerHeight(!1);
          else {
            if (s.byRow && n.length <= 1) return void n.css(s.property, "");
            n.each(function () {
              var e = t(this),
                o = e.attr("style"),
                n = e.css("display");
              "inline-block" !== n &&
                "flex" !== n &&
                "inline-flex" !== n &&
                (n = "block"),
                ((n = { display: n })[s.property] = ""),
                e.css(n),
                e.outerHeight(!1) > a && (a = e.outerHeight(!1)),
                o ? e.attr("style", o) : e.css("display", "");
            });
          }
          n.each(function () {
            var o = t(this),
              n = 0;
            (s.target && o.is(s.target)) ||
              ("border-box" !== o.css("box-sizing") &&
                ((n +=
                  e(o.css("border-top-width")) +
                  e(o.css("border-bottom-width"))),
                (n += e(o.css("padding-top")) + e(o.css("padding-bottom")))),
              o.css(s.property, a - n + "px"));
          });
        }),
        a.each(function () {
          var e = t(this);
          e.attr("style", e.data("style-cache") || null);
        }),
        r._maintainScroll &&
          t(window).scrollTop((h / i) * t("html").outerHeight(!0)),
        this
      );
    }),
    (r._applyDataApi = function () {
      var e = {};
      t("[data-match-height], [data-mh]").each(function () {
        var o = t(this),
          n = o.attr("data-mh") || o.attr("data-match-height");
        e[n] = n in e ? e[n].add(o) : o;
      }),
        t.each(e, function () {
          this.matchHeight(!0);
        });
    }),
    (r._update = function (e, o) {
      if (o && "resize" === o.type) {
        var n = t(window).width();
        if (n === a) return;
        a = n;
      }
      e
        ? -1 === i &&
          (i = setTimeout(function () {
            s(o), (i = -1);
          }, r._throttle))
        : s(o);
    }),
    t(r._applyDataApi);
  var l = t.fn.on ? "on" : "bind";
  t(window)[l]("load", function (t) {
    r._update(!1, t);
  }),
    t(window)[l]("resize orientationchange", function (t) {
      r._update(!0, t);
    });
});
