<input aria-label="Open or close menu" class="mtoggle" id="mnav" type="checkbox"/>
<header class="nav" id="nav">
    <div class="wrap">
        <a aria-label="Juniorun home" class="logo" href="#top">
            <img alt="juniorun logo" height="72" src="<?= base_url(); ?>public/frontend/img/logo.png" />
            <!-- <svg aria-hidden="true" height="36" viewbox="0 0 40 34" width="42"><circle cx="11" cy="6" fill="#FF3E8A" r="4"></circle><path d="M11 11l-3 10m-5-6l8-3 6 4M8 21l-4 9m4-9l7 7" fill="none" stroke="#FF3E8A" stroke-linecap="round" stroke-width="3"></path><circle cx="28" cy="6" fill="currentColor" r="4"></circle><path d="M28 11l-2 10m-6-8l8-2 5 5M26 21l-3 9m3-9l7 8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="3"></path><path d="M2 32h36" stroke="#FFC72C" stroke-linecap="round" stroke-width="3"></path></svg>
            <span>JUNIOR<b>RUN</b><small>FIT KID · HEALTHY ADULT</small></span> -->
        </a>
        <div class="item"><a href="<?= base_url(); ?>">Home</a></div>
        <div class="item"><a href="#about">About</a>
            <div class="mega">
                <a href="<?= base_url('about/juniorun'); ?>">Juniorun<small>Multicity running event for children</small></a>
                <a href="<?= base_url('about/fit-kid-healthy-adult'); ?>">Fit Kid, Healthy Adult</a>
            </div>
        </div>
        <!-- <div class="item"><a href="#categories">Race Categories</a>
            <div class="mega">
                <a href="#categories">Category 1</a>
                <a href="#categories">Category 2</a>
                <a href="#categories">Category 3</a>
                <a href="#parents">Group Registration</a>
            </div>
        </div> -->
        <div class="item"><a href="#events">Cities</a>
            <div class="mega">
                <a href="<?= base_url('city/gurgaon'); ?>">Juniorun Gurgaon</a>
                <a href="<?= base_url('city/new-delhi'); ?>">Juniorun New Delhi</a>
                <a href="<?= base_url('city/jaipur'); ?>">Juniorun Jaipur</a>
            </div>
        </div>
        <div class="item"><a href="<?= base_url('events'); ?>">Events</a>
            <!-- <div class="mega">
                <a href="<= base_url('events/juniorun-gurgaon-2027'); ?>">Juniorun New Delhi 2027<small>5th Edition</small></a>
                <a href="<= base_url('events/juniorun-gurgaon-2027'); ?>">2nd Edition</a>
                <a href="#events">Past Events<small>Gurgaon, New Delhi, Jaipur</small></a>
            </div> -->
        </div>
        <div class="item"><a href="<?= base_url('contact-us'); ?>">Contact</a></div>
        <!-- <a class="btn pri" href="#register">Register Now</a> -->
        <!-- <label class="burger" for="mnav">Menu</label> -->
        <label class="burger" for="mnav" aria-label="Open or close menu"><i></i><i></i><i></i></label>
    </div>
</header>