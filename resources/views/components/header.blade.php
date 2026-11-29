@props([
    "first" => "Tech",
    "last" => "NewsDex"
])

<header>
    <div class="wrap bar">
        <a href="/" class="logo" aria-label="TechNews home">{{$first}}<span>{{$last}}</span></a>
        <nav aria-label="Main">
            <a href="#latest">Latest</a>
            <a href="#why">Why TechNews</a>
            <a href="/about">About</a>
            <a href="/contact-us">Contact-us</a>
            <a href="#subscribe" class="btn">Subscribe</a>
        </nav>
    </div>
</header>