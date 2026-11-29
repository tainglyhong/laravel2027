<footer>
    <div class="wrap">
        <span>© <span id="yr">2026</span> TechNews. All rights reserved.</span>
        <nav aria-label="Footer"><a href="#latest">Latest</a><a href="about.html">About</a><a
                href="#subscribe">Subscribe</a></nav>
    </div>
</footer>

<script>
    // Sample stories – replace with your own posts or load them from your backend.
    var POSTS = [
        { t: "AI", h: "Open-source models are catching up fast", p: "Free models now handle many tasks that needed paid tools a year ago.", m: "4 min read", c: "#dbe4ff" },
        { t: "Web", h: "Browsers get smarter about tracking", p: "New built-in controls make it easier to keep your browsing private.", m: "3 min read", c: "#d9f2e6" },
        { t: "Security", h: "Password managers explained simply", p: "What they do, why they are safer, and how to switch in ten minutes.", m: "5 min read", c: "#ffe3dc" },
        { t: "Gadgets", h: "Choosing a laptop for coding in 2026", p: "RAM, battery life, and screen: the three specs that matter most.", m: "6 min read", c: "#fff1cc" },
        { t: "AI", h: "How to use AI tools without losing your skills", p: "Practical habits for students and developers who use AI every day.", m: "4 min read", c: "#e6dcff" },
        { t: "Web", h: "Why fast websites win more readers", p: "A few small changes to images and fonts can cut load time in half.", m: "3 min read", c: "#d6f0f7" }
    ];
    var TOPICS = ["All", "AI", "Web", "Security", "Gadgets"];
    var grid = document.getElementById("grid"), chips = document.getElementById("chips");

    function render(topic) {
        var list = POSTS.filter(function (p) { return topic === "All" || p.t === topic; });
        grid.innerHTML = list.length ? list.map(function (p) {
            return '<article class="post"><div class="thumb" style="background:' + p.c + '"></div><div class="in">' +
                '<span class="tag">' + p.t + '</span><h3>' + p.h + '</h3><p>' + p.p + '</p><span class="meta">' + p.m + '</span></div></article>';
        }).join("") : '<p class="empty">No stories in this topic yet.</p>';
    }
    TOPICS.forEach(function (t, i) {
        var b = document.createElement("button");
        b.className = "chip"; b.textContent = t; b.setAttribute("aria-pressed", i === 0);
        b.addEventListener("click", function () {
            chips.querySelectorAll(".chip").forEach(function (c) { c.setAttribute("aria-pressed", c === b); });
            render(t);
        });
        chips.appendChild(b);
    });
    render("All");

    // Subscribe forms: simple email check (connect to your mail service or Laravel route later)
    document.querySelectorAll("[data-sub]").forEach(function (f) {
        f.addEventListener("submit", function (e) {
            e.preventDefault();
            var note = f.parentNode.querySelector("[data-note]"), v = f.email.value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { note.className = "note err"; note.textContent = "Enter a valid email address, like you@example.com."; return; }
            note.className = "note ok"; note.textContent = "You’re subscribed. Check your inbox tomorrow morning."; f.reset();
        });
    });
    document.getElementById("yr").textContent = new Date().getFullYear();
</script>