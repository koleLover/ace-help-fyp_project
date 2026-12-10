<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'ACE Interactive Journey')</title>
    @stack("head")
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset("img/favicon.png") }}?v=3" />
    <link rel="shortcut icon" href="{{ asset("favicon.ico") }}?v=3" />
    <link rel="apple-touch-icon" href="{{ asset("img/apple-touch-icon.png") }}?v=3" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- Fixed futuristic background, shared by every page --}}
    <div class="bg-world" aria-hidden="true">
        <i class="bg-orb bg-orb--1"></i><i class="bg-orb bg-orb--2"></i><i class="bg-orb bg-orb--3"></i><i class="bg-orb bg-orb--4"></i>
        <i class="bg-beam"></i>
        <svg class="bg-glass bg-glass--l" viewBox="0 0 200 200"><defs><linearGradient id="bgg1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".75"/><stop offset="1" stop-color="#b9c8ff" stop-opacity=".25"/></linearGradient></defs><rect x="20" y="20" width="160" height="160" rx="40" fill="url(#bgg1)" stroke="#fff" stroke-opacity=".8" stroke-width="2"/><rect x="48" y="48" width="104" height="104" rx="28" fill="none" stroke="#fff" stroke-opacity=".6" stroke-width="2"/></svg>
        <svg class="bg-glass bg-glass--r" viewBox="0 0 200 200"><circle cx="100" cy="100" r="82" fill="url(#bgg1)" stroke="#fff" stroke-opacity=".8" stroke-width="2"/><ellipse cx="100" cy="100" rx="82" ry="26" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="2" transform="rotate(-24 100 100)"/></svg>
        <svg class="bg-waves" viewBox="0 0 1440 360" preserveAspectRatio="none">
            <defs>
                <linearGradient id="bgw1" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#8fb4ff" stop-opacity=".55"/><stop offset=".5" stop-color="#c3b6ff" stop-opacity=".45"/><stop offset="1" stop-color="#8fd0ff" stop-opacity=".55"/></linearGradient>
                <linearGradient id="bgw2" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#6f93f0" stop-opacity=".5"/><stop offset="1" stop-color="#a99bf5" stop-opacity=".5"/></linearGradient>
                <linearGradient id="bgw3" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2a4fa8" stop-opacity=".38"/><stop offset="1" stop-color="#14306f" stop-opacity=".55"/></linearGradient>
            </defs>
            <path class="bg-wave bg-wave--1" d="M0 190C170 120 330 120 520 175S880 270 1100 205 1330 120 1440 150V360H0Z" fill="url(#bgw1)"/>
            <path class="bg-wave bg-wave--2" d="M0 240C200 185 380 205 560 245S940 300 1140 250 1360 200 1440 215V360H0Z" fill="url(#bgw2)"/>
            <path class="bg-wave bg-wave--3" d="M0 295C240 255 430 275 640 305S1030 335 1210 295 1380 270 1440 280V360H0Z" fill="url(#bgw3)"/>
            <path d="M0 190C170 120 330 120 520 175S880 270 1100 205 1330 120 1440 150" fill="none" stroke="#fff" stroke-opacity=".75" stroke-width="2"/>
            <path d="M0 240C200 185 380 205 560 245S940 300 1140 250 1360 200 1440 215" fill="none" stroke="#fff" stroke-opacity=".45" stroke-width="1.5"/>
        </svg>
        <svg class="bg-edge bg-edge--l" viewBox="0 0 220 900" preserveAspectRatio="none"><path d="M0 0C120 140 40 300 130 470S60 760 0 900Z" fill="url(#bgw1)"/><path d="M0 80C90 210 20 350 100 500S40 760 0 840" fill="none" stroke="#fff" stroke-opacity=".6" stroke-width="2"/></svg>
        <svg class="bg-edge bg-edge--r" viewBox="0 0 220 900" preserveAspectRatio="none"><path d="M220 0C100 160 180 320 90 500S160 780 220 900Z" fill="url(#bgw2)"/><path d="M220 60C130 210 200 360 120 520S180 780 220 860" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="2"/></svg>
    </div>
    <script>
        // Step viewer: turns a long list of steps with screenshots into one step at a time (Back / Next).
        // Used by the pop-ups and by the right-hand panel on the module pages.
        window.aceStepper = function (root) {
            var list = root && root.querySelector("ol.gi-steps");
            if (!list) return;
            var items = Array.prototype.slice.call(list.children);
            if (items.length < 2 || !list.querySelector("img.gi-shot")) return;   // only for long, picture-heavy steps

            var steps = items.map(function (li) {
                var p = li.querySelector("p"), im = li.querySelector("img.gi-shot");
                return { html: p ? p.innerHTML : "", src: im ? im.getAttribute("src") : "", alt: im ? im.getAttribute("alt") : "" };
            });
            var box = document.createElement("div");
            box.className = "gi-stepper";
            box.innerHTML =
                '<div class="gi-stepper__bar"><div class="gi-stepper__dots"></div><span class="gi-stepper__count"></span></div>' +
                '<div class="gi-stepper__stage"><p class="gi-stepper__text"></p><button type="button" class="gi-stepper__zoom" aria-label="Enlarge screenshot"><img alt=""><span>Click to enlarge</span></button></div>' +
                '<div class="gi-stepper__nav"><button type="button" class="gi-stepper__btn" data-dir="-1">← Back</button><button type="button" class="gi-stepper__btn gi-stepper__btn--next" data-dir="1">Next step →</button></div>';
            var dots = box.querySelector(".gi-stepper__dots"), count = box.querySelector(".gi-stepper__count");
            var text = box.querySelector(".gi-stepper__text"), zoom = box.querySelector(".gi-stepper__zoom"), img = zoom.querySelector("img");
            var back = box.querySelector('[data-dir="-1"]'), next = box.querySelector('[data-dir="1"]');
            var now = 0;
            steps.forEach(function (s, i) {
                var b = document.createElement("button");
                b.type = "button"; b.textContent = i + 1; b.setAttribute("aria-label", "Step " + (i + 1));
                b.addEventListener("click", function () { go(i); });
                dots.appendChild(b);
            });
            function go(i) {
                now = Math.max(0, Math.min(steps.length - 1, i));
                var s = steps[now];
                text.innerHTML = s.html;
                zoom.hidden = !s.src;
                if (s.src) { img.src = s.src; img.alt = s.alt; }
                count.textContent = "Step " + (now + 1) + " of " + steps.length;
                Array.prototype.forEach.call(dots.children, function (d, k) {
                    d.classList.toggle("is-active", k === now);
                    d.classList.toggle("is-done", k < now);
                });
                back.disabled = now === 0;
                next.disabled = now === steps.length - 1;
            }
            back.addEventListener("click", function () { go(now - 1); });
            next.addEventListener("click", function () { go(now + 1); });
            zoom.addEventListener("click", function () {
                var o = document.createElement("div");
                o.className = "gi-lightbox";
                o.innerHTML = '<img src="' + img.src + '" alt="' + (img.alt || "") + '"><span>Click anywhere to close</span>';
                o.addEventListener("click", function () { o.remove(); });
                (document.querySelector("dialog[open]") || document.body).appendChild(o);
            });
            list.replaceWith(box);
            go(0);
        };
    </script>
    @yield('content')

    {{-- The ACE AI Assistant is drawn into this element by resources/js/chatbot.js --}}
    <div class="ace-chatbot" id="ace-chatbot"></div>
    @stack('after-content')
    <button type="button" class="to-top to-bottom" id="to-bottom" aria-label="Go to bottom" title="Go to bottom">
        <x-icon name="chevron" :size="22" />
    </button>
    <button type="button" class="to-top" id="to-top" aria-label="Back to top" title="Back to top">
        <x-icon name="chevron" :size="22" />
    </button>
    <script>
        (function () {
            var up = document.getElementById("to-top");
            var down = document.getElementById("to-bottom");
            function pageEnd() { return Math.max(document.body.scrollHeight, document.documentElement.scrollHeight); }
            function check() {
                // Up button: after scrolling down a little. Down button: until we are near the end of the page.
                up.classList.toggle("to-top--show", window.scrollY > 400);
                // Down button sits at the bottom spot first; it moves up when the up button appears under it.
                down.classList.toggle("to-bottom--raised", window.scrollY > 400);
                down.classList.toggle("to-top--show", window.scrollY + window.innerHeight < pageEnd() - 300);
            }
            window.addEventListener("scroll", check, { passive: true });
            window.addEventListener("resize", check);
            up.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });
            // Down button: go to the next section of the page, one step at a time.
            // The page is made of top-level <section> blocks (hero, "what you can do", help banner ...) and the footer.
            function sections() {
                var list = [];
                document.querySelectorAll("section, footer").forEach(function (el) {
                    if (el.parentElement.closest("section")) return;              // only top-level sections
                    if (el.closest("dialog, [hidden]")) return;                    // skip hidden pop-up templates
                    var r = el.getBoundingClientRect();
                    if (r.height < 40) return;
                    list.push(r.top + window.scrollY);
                });
                return list.sort(function (a, b) { return a - b; });
            }
            down.addEventListener("click", function () {
                var y = window.scrollY, vh = window.innerHeight, maxY = pageEnd() - vh;
                var next = sections().filter(function (t) { return t - 16 > y + vh * 0.3; })[0];
                var dest = next === undefined ? maxY : next - 16;
                // A very tall section: move about one screen at a time instead of jumping past its middle.
                if (dest - y > vh * 1.6) dest = y + vh * 0.85;
                dest = Math.min(dest, maxY);
                if (dest <= y + 4) dest = maxY;
                window.scrollTo({ top: dest, behavior: "smooth" });
            });
            check();
        })();
    </script>
</body>
</html>
