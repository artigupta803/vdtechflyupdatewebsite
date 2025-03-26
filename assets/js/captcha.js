for (var cards = $(".captcha-container1 ul li"), i = 0; i < cards.length; i++) {
  var target = Math.floor(Math.random() * cards.length - 1) + 1,
    target2 = Math.floor(Math.random() * cards.length - 1) + 1;
  cards.eq(target).before(cards.eq(target2));
}
var last = $(".captcha-container1 ul li:nth-child(7)"),
  last1 = $(".captcha-container1 ul li:nth-child(6)");
last.hasClass("a") || last1.hasClass("a")
  ? last.hasClass("a")
    ? (last1.hide(), $(".captcha-container1 ul li:nth-child(5)").hide())
    : (last.hide(), $(".captcha-container1 ul li:nth-child(5)").hide())
  : (last.hide(), last1.hide()),
  $(".captcha-container1 ul li").click(function () {
    $(this).hasClass("a")
      ? ($(".captcha-container1").removeClass("fruitfail"),
        $(".captcha-container1").addClass("fruitsuccess"),
        $("#almsg1").html("Thanks!"),
        $(".tr_catcha").submit(function (a) {
          return !0;
        }))
      : $(this).hasClass("k")
      ? ($(".captcha-container1").removeClass("fruitsuccess"),
        $(".captcha-container1").addClass("fruitfail"),
        $("#almsg1").html("I'm a Kiwi!"),
        setTimeout(function () {
          $("#almsg1").html("Click on the Apple to prove you're human.");
        }, 1e3))
      : $(this).hasClass("o")
      ? ($(".captcha-container1").removeClass("fruitsuccess"),
        $(".captcha-container1").addClass("fruitfail"),
        $("#almsg1").html("This is not the fruit you are looking for!"),
        setTimeout(function () {
          $("#almsg1").html("Click on the Apple to prove you're human.");
        }, 1e3))
      : $(this).hasClass("c")
      ? ($(".captcha-container1").removeClass("fruitsuccess"),
        $(".captcha-container1").addClass("fruitfail"),
        $("#almsg1").html("You can't be serious!"),
        setTimeout(function () {
          $("#almsg1").html("Click on the Apple to prove you're human.");
        }, 1e3))
      : $(this).hasClass("pe")
      ? ($(".captcha-container1").removeClass("fruitsuccess"),
        $(".captcha-container1").addClass("fruitfail"),
        $("#almsg1").html("Oh dear, it's a Pear!"),
        setTimeout(function () {
          $("#almsg1").html("Click on the Apple to prove you're human.");
        }, 1e3))
      : $(this).hasClass("t")
      ? ($(".captcha-container1").removeClass("fruitsuccess"),
        $(".captcha-container1").addClass("fruitfail"),
        $("#almsg1").html("Some say Tomato, I say wrong again!"),
        setTimeout(function () {
          $("#almsg1").html("Click on the Apple to prove you're human.");
        }, 1e3))
      : $(this).hasClass("b")
      ? ($(".captcha-container1").removeClass("fruitsuccess"),
        $(".captcha-container1").addClass("fruitfail"),
        $("#almsg1").html("Berry very wrong"),
        setTimeout(function () {
          $("#almsg1").html("Click on the Apple to prove you're human.");
        }, 1e3))
      : ($(".captcha-container1").removeClass("fruitsuccess"),
        $(".captcha-container1").addClass("fruitfail"));
  });
for (cards = $(".captcha-container2 ul li"), i = 0; i < cards.length; i++) {
  (target = Math.floor(Math.random() * cards.length - 1) + 1),
    (target2 = Math.floor(Math.random() * cards.length - 1) + 1);
  cards.eq(target).before(cards.eq(target2));
}
(last = $(".captcha-container2 ul li:nth-child(7)")),
  (last1 = $(".captcha-container2 ul li:nth-child(6)"));
last.hasClass("t") || last1.hasClass("t")
  ? last.hasClass("t")
    ? (last1.hide(), $(".captcha-container2 ul li:nth-child(5)").hide())
    : (last.hide(), $(".captcha-container2 ul li:nth-child(5)").hide())
  : (last.hide(), last1.hide()),
  $(".captcha-container2 ul li").click(function () {
    $(this).hasClass("t")
      ? ($(".captcha-container2").removeClass("fruitfail"),
        $(".captcha-container2").addClass("fruitsuccess"),
        $("#almsg2").html("Thanks!"),
        $(".tr_catcha").submit(function (a) {
          return !0;
        }))
      : $(this).hasClass("k")
      ? ($(".captcha-container2").removeClass("fruitsuccess"),
        $(".captcha-container2").addClass("fruitfail"),
        $("#almsg2").html("I'm a Kiwi!"),
        setTimeout(function () {
          $("#almsg2").html("Click on the Tomato to prove you're human.");
        }, 1e3))
      : $(this).hasClass("a")
      ? ($(".captcha-container2").removeClass("fruitsuccess"),
        $(".captcha-container2").addClass("fruitfail"),
        $("#almsg2").html("This is not the fruit you are looking for!"),
        setTimeout(function () {
          $("#almsg2").html("Click on the Tomato to prove you're human.");
        }, 1e3))
      : $(this).hasClass("c")
      ? ($(".captcha-container2").removeClass("fruitsuccess"),
        $(".captcha-container2").addClass("fruitfail"),
        $("#almsg2").html("You can't be serious!"),
        setTimeout(function () {
          $("#almsg2").html("Click on the Tomato to prove you're human.");
        }, 1e3))
      : $(this).hasClass("pe")
      ? ($(".captcha-container2").removeClass("fruitsuccess"),
        $(".captcha-container2").addClass("fruitfail"),
        $("#almsg2").html("Oh dear, it's a Pear!"),
        setTimeout(function () {
          $("#almsg2").html("Click on the Tomato to prove you're human.");
        }, 1e3))
      : $(this).hasClass("o")
      ? ($(".captcha-container2").removeClass("fruitsuccess"),
        $(".captcha-container2").addClass("fruitfail"),
        $("#almsg2").html("Some say orange, I say wrong again!"),
        setTimeout(function () {
          $("#almsg2").html("Click on the Tomato to prove you're human.");
        }, 1e3))
      : $(this).hasClass("b")
      ? ($(".captcha-container2").removeClass("fruitsuccess"),
        $(".captcha-container2").addClass("fruitfail"),
        $("#almsg2").html("Berry very wrong"),
        setTimeout(function () {
          $("#almsg2").html("Click on the Tomato to prove you're human.");
        }, 1e3))
      : ($(".captcha-container2").removeClass("fruitsuccess"),
        $(".captcha-container2").addClass("fruitfail"));
  });
for (cards = $(".captcha-container3 ul li"), i = 0; i < cards.length; i++) {
  (target = Math.floor(Math.random() * cards.length - 1) + 1),
    (target2 = Math.floor(Math.random() * cards.length - 1) + 1);
  cards.eq(target).before(cards.eq(target2));
}
(last = $(".captcha-container3 ul li:nth-child(7)")),
  (last1 = $(".captcha-container3 ul li:nth-child(6)"));
last.hasClass("pe") || last1.hasClass("pe")
  ? last.hasClass("pe")
    ? (last1.hide(), $(".captcha-container3 ul li:nth-child(5)").hide())
    : (last.hide(), $(".captcha-container3 ul li:nth-child(5)").hide())
  : (last.hide(), last1.hide()),
  $(".captcha-container3 ul li").click(function () {
    $(this).hasClass("pe")
      ? ($(".captcha-container3").removeClass("fruitfail"),
        $(".captcha-container3").addClass("fruitsuccess"),
        $("#almsg3").html("Thanks!"),
        $(".tr_catcha").submit(function (a) {
          return !0;
        }))
      : $(this).hasClass("k")
      ? ($(".captcha-container3").removeClass("fruitsuccess"),
        $(".captcha-container3").addClass("fruitfail"),
        $("#almsg3").html("I'm a Kiwi!"),
        setTimeout(function () {
          $("#almsg3").html("Click on the Pear to prove you're human.");
        }, 1e3))
      : $(this).hasClass("a")
      ? ($(".captcha-container3").removeClass("fruitsuccess"),
        $(".captcha-container3").addClass("fruitfail"),
        $("#almsg3").html("This is not the fruit you are looking for!"),
        setTimeout(function () {
          $("#almsg3").html("Click on the Pear to prove you're human.");
        }, 1e3))
      : $(this).hasClass("c")
      ? ($(".captcha-container3").removeClass("fruitsuccess"),
        $(".captcha-container3").addClass("fruitfail"),
        $("#almsg3").html("You can't be serious!"),
        setTimeout(function () {
          $("#almsg3").html("Click on the Pear to prove you're human.");
        }, 1e3))
      : $(this).hasClass("o")
      ? ($(".captcha-container3").removeClass("fruitsuccess"),
        $(".captcha-container3").addClass("fruitfail"),
        $("#almsg3").html("Oh dear, it's a orange!"),
        setTimeout(function () {
          $("#almsg3").html("Click on the Pear to prove you're human.");
        }, 1e3))
      : $(this).hasClass("t")
      ? ($(".captcha-container3").removeClass("fruitsuccess"),
        $(".captcha-container3").addClass("fruitfail"),
        $("#almsg3").html("Some say Tomato, I say wrong again!"),
        setTimeout(function () {
          $("#almsg3").html("Click on the Pear to prove you're human.");
        }, 1e3))
      : $(this).hasClass("b")
      ? ($(".captcha-container3").removeClass("fruitsuccess"),
        $(".captcha-container3").addClass("fruitfail"),
        $("#almsg3").html("Berry very wrong"),
        setTimeout(function () {
          $("#almsg3").html("Click on the Pear to prove you're human.");
        }, 1e3))
      : ($(".captcha-container3").removeClass("fruitsuccess"),
        $(".captcha-container3").addClass("fruitfail"));
  });
