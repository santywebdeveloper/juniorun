(function () {
  // 1. Countdown (#cd or any [data-date])
  var cds = document.querySelectorAll("[data-date]");
  function tickCountdowns() {
    var now = Date.now();
    cds.forEach(function (c) {
      var target = new Date(c.dataset.date).getTime();
      if (Number.isNaN(target)) return;

      var s = Math.max(0, Math.floor((target - now) / 1000));
      var v = [
        Math.floor(s / 86400),
        Math.floor((s % 86400) / 3600),
        Math.floor((s % 3600) / 60),
        s % 60
      ];
      var b = c.getElementsByTagName("b");
      for (var i = 0; i < Math.min(4, b.length); i++) {
        b[i].textContent = String(v[i]).padStart(2, "0");
      }
    });
  }

  if (cds.length) {
    tickCountdowns();
    setInterval(tickCountdowns, 1000);
  }

  // 2. Hero slider (using .hero instead of #top)
  var calm = matchMedia("(prefers-reduced-motion: reduce)").matches;
  var hero = document.querySelector(".hero");

  if (hero) {
    var sl = hero.querySelectorAll(".slide");
    var dots = hero.querySelectorAll("[data-go]");
    var pp = hero.querySelector(".pp");
    var i = 0;
    var paused = calm;
    var timer;

    function show(n) {
      if (!sl.length) return;
      i = ((n % sl.length) + sl.length) % sl.length;
      sl.forEach(function (e, k) {
        e.classList.toggle("on", k === i);
      });
      dots.forEach(function (d, k) {
        d.setAttribute("aria-current", k === i);
      });
    }

    function play() {
      clearInterval(timer);
      if (pp) pp.textContent = paused ? "Play" : "Pause";
      if (!paused && sl.length > 1) {
        timer = setInterval(function () {
          show(i + 1);
        }, 6000);
      }
    }

    dots.forEach(function (d, k) {
      d.onclick = function () {
        show(k);
        play();
      };
    });

    if (pp) {
      pp.onclick = function () {
        paused = !paused;
        play();
      };
    }

    show(0);
    play();
  }

  // 3. Scroll reveal
  if (!calm && "IntersectionObserver" in window) {
    document.documentElement.classList.add("anim");
    var io = new IntersectionObserver(
      function (es) {
        var n = 0;
        es.forEach(function (e) {
          if (!e.isIntersecting) return;
          e.target.style.setProperty("--d", (n++ * 0.1) + "s");
          e.target.classList.add("in");
          io.unobserve(e.target);
        });
      },
      { threshold: 0.1 }
    );

    document
      .querySelectorAll(
        "main section:not(.hero) :is(h2,.km,.lead,.note,.band p,.btn,.card,.bib,.stats>div,.train>div,.gal figure,.polaroid,details,.cd>div,.pic img)"
      )
      .forEach(function (e) {
        if (e.parentElement && e.parentElement.closest(".card,.bib")) return;
        e.classList.add("rv");
        io.observe(e);
      });
  }

  // 4. Number counters
  var counters = document.querySelectorAll("[data-count]");
  if (!counters.length || !("IntersectionObserver" in window) || calm) return;

  var countIo = new IntersectionObserver(
    function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        countIo.unobserve(e.target);
        var el = e.target;
        var end = Number(el.dataset.count);
        if (Number.isNaN(end)) return;
        var suf = el.dataset.suf || "";
        var st = null;

        function f(ts) {
          st = st || ts;
          var p = Math.min(1, (ts - st) / 1600);
          var v = Math.round(end * (1 - Math.pow(1 - p, 3)));
          el.textContent = (end < 10 ? String(v).padStart(2, "0") : v.toLocaleString("en-US")) + suf;
          if (p < 1) requestAnimationFrame(f);
        }
        requestAnimationFrame(f);
      });
    },
    { threshold: 0.6 }
  );

  counters.forEach(function (e) {
    countIo.observe(e);
  });
})();

(function(){
  var sl=document.querySelectorAll(".evsl"),dt=document.querySelectorAll(".sdots2 button"),i=0,t,box=document.querySelector(".ev-slider");
  function go(n){i=(n+sl.length)%sl.length;sl.forEach(function(e,k){e.classList.toggle("on",k===i)});dt.forEach(function(d,k){d.setAttribute("aria-current",k===i)})}
  function play(){clearInterval(t);if(!matchMedia("(prefers-reduced-motion: reduce)").matches)t=setInterval(function(){go(i+1)},5000)}
  document.querySelector(".sprev").onclick=function(){go(i-1);play()};document.querySelector(".snext").onclick=function(){go(i+1);play()};
  dt.forEach(function(d,k){d.onclick=function(){go(k);play()}});box.onmouseenter=function(){clearInterval(t)};box.onmouseleave=play;play();
  var c=document.getElementById("cdn"),b=c.getElementsByTagName("b"),T=new Date("2027-04-04T00:00:00+05:30").getTime();
  function u(){var s=Math.max(0,Math.floor((T-Date.now())/1e3)),v=[Math.floor(s/86400),Math.floor(s%86400/3600),Math.floor(s%3600/60),s%60];for(var k=0;k<4;k++)b[k].textContent=String(v[k]).padStart(2,"0")}u();setInterval(u,1000)
})();

// 5. Center the active tab in the tabs container - bib expo, race day information, faq, etc.
(function(){
  var t=document.querySelector(".esn-tabs"),a=t&&t.querySelector(".on");if(a)t.scrollLeft=a.offsetLeft-(t.clientWidth-a.offsetWidth)/2
})();
