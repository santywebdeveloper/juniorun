<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content'); ?>

<section aria-label="Juniorun highlights" class="hero" id="top">
    <div class="slides">
        <div class="slide">
            <img class="bg" src="<?= base_url('public/frontend/img/').'image_1.jpg'; ?>" alt="Happy girl in a rainbow wig running hand in hand with her dad at Juniorun, a kids running event">
            <div class="wrap">
                <div class="in">
                    <p class="km">Gurgaon | New Delhi | Jaipur</p>
                    <h1>Juniorun: India’s Only <em>Timed Competitive Run</em> for Juniors</h1>
                    <p class="s">Juniorun is a multi-city running event exclusively designed for children of all age groups to raise awareness and promote fitness.</p>
                    <div class="cta">
                        <a class="btn pri" href="#register">Registration opens 11 January<!-- Register Now --></a>
                        <a class="btn wh" href="#cities">Pick Your City</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide s2">
            <img class="bg" src="<?= base_url('public/frontend/img/').'image_2.jpg'; ?>" alt="Children in race bibs running along the red carpet at Juniorun">
            <div class="wrap">
                <div class="in">
                    <p class="km">Fit Kid, Healthy Adult</p>
                    <h2>Little Strides, <em>Big Confidence</em></h2>
                    <p class="s">Every stride builds a stronger child, and every finish line celebrates achievement.</p>
                    <div class="cta">
                        <!-- <a class="btn ye" href="#categories">See Race Categories</a> -->
                        <a class="btn wh" href="<?= base_url('/events'); ?>">View Events</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div aria-hidden="true" class="sdots">
        <i></i>
        <i></i>
    </div>
</section>

<section class="nx" id="next" aria-label="Upcoming Juniorun races">
    <div class="wrap">
        <div class="shead" data-aos="fade-up">
            <p class="km">Upcoming races</p>
            <h2>Next Juniorun</h2>
        </div>
        <div class="evgrid">
            <div class="evw" data-aos="fade-up">
                <article class="ev">
                    <div class="evinfo">
                        <span class="evtag">Gurgaon · Haryana</span>
                        <h3>Juniorun Gurgaon 2027</h3>
                        <div class="evmeta">
                            <span><b>Date:</b> Sunday, 4 April 2027</span>
                            <span><b>Venue:</b> DLF CyberHub, Gurgaon</span>
                        </div>
                    </div>
                    <div class="evcd" data-date="2027-04-04T00:00:00+05:30" role="timer" aria-label="Countdown to Juniorun Gurgaon 2027">
                        <div>
                            <b>--</b>
                            <span>Days</span>
                        </div>
                        <div>
                            <b>--</b>
                            <span>Hours</span>
                        </div>
                        <div>
                            <b>--</b>
                            <span>Mins</span>
                        </div>
                        <div>
                            <b>--</b>
                            <span>Secs</span>
                        </div>
                    </div>
                    <div class="evfoot">
                        <p>Registration: 11 January – 15 March 2027</p>
                        <a class="btn pri" href="#register">Registration opens 11 January <!-- Register Now --></a>
                    </div>
                </article>
            </div>
            
            <!-- <div class="evw" data-aos="fade-up">
                <article class="ev">
                    <div class="evinfo">
                        <span class="evtag">New Delhi · Delhi</span>
                        <h3>Juniorun New Delhi 2027</h3>
                        <div class="evmeta">
                            <span><b>Date:</b> Sunday, 18 April 2027</span>
                            <span><b>Venue:</b> Jawaharlal Nehru Stadium, New Delhi</span>
                        </div>
                    </div>
                    <div class="evcd" data-date="2027-04-18T00:00:00+05:30" role="timer" aria-label="Countdown to Juniorun New Delhi 2027">
                        <div>
                            <b>--</b><span>Days</span>
                        </div>
                        <div>
                            <b>--</b><span>Hours</span>
                        </div>
                        <div>
                            <b>--</b><span>Mins</span>
                        </div>
                        <div>
                            <b>--</b><span>Secs</span>
                        </div>
                    </div>
                    <div class="evfoot">
                        <p>Registration: 23 January – 23 March 2027</p>
                        <a class="btn pri" href="#register">Register Now</a>
                    </div>
                </article>
            </div> -->
        </div>
    </div>
</section>

<section class="cy" id="cities">
    <div class="wrap">
        <p class="km" data-aos="fade-up">Choose Your City</p>
        <h2 data-aos="fade-up">Where will your little runner start?</h2>
        <div class="tgrid">
            <div data-aos="fade-up" data-aos-delay="0">
                <a class="tk c1" href="<?= base_url('city/gurgaon'); ?>">
                    <div class="tt">
                        <span>Haryana</span>
                    </div>
                    <div class="cut"></div>
                    <div class="tb">
                        <h3>Juniorun Gurgaon</h3>
                        <p>Gurgaon, Haryana</p>
                        <span class="pill on">Upcoming edition</span><strong>See the event →</strong>
                    </div>
                </a>
            </div>
            <div data-aos="fade-up" data-aos-delay="150">
                <a class="tk c2" href="<?= base_url('city/new-delhi'); ?>">
                    <div class="tt"><span>Delhi</span></div>
                    <div class="cut"></div>
                    <div class="tb"><h3>Juniorun New Delhi</h3><p>New Delhi, Delhi</p><span class="pill">Edition to be announced</span><strong>See the event →</strong></div>
                </a>
            </div>
            <div data-aos="fade-up" data-aos-delay="300">
                <a class="tk c3" href="<?= base_url('city/jaipur'); ?>">
                    <div class="tt"><span>Rajasthan</span></div>
                    <div class="cut"></div>
                    <div class="tb"><h3>Juniorun Jaipur</h3><p>Jaipur, Rajasthan</p><span class="pill">Edition to be announced</span><strong>See the event →</strong></div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- <section class="nums">
    <div class="wrap">
        <div class="stats">
            <div data-aos="zoom-in-up"><b>3</b>
                <span>Cities: Gurgaon, New Delhi, Jaipur</span>
            </div>
            <div data-aos="zoom-in-up" data-aos-delay="150"><b>6</b>
                <span>Events from 2018 to 2020</span>
            </div>
            <div data-aos="zoom-in-up" data-aos-delay="300"><b>All Age Groups</b>
                <span>Children of every age group</span>
            </div>
            <div data-aos="zoom-in-up"><b>Timed</b>
                <span>Competitive run for juniors</span>
            </div>
        </div>
    </div>
</section> -->

<section id="about">
    <div class="wrap two">
        <div>
            <p class="km" data-aos="fade-up">The Event</p>
            <h2 data-aos="fade-up">About Juniorun</h2>
            <p class="lead" data-aos="fade-up">JUNIORUN is a multi-city running event exclusively designed for children of all age groups to raise awareness and promote fitness. It is a sincere effort to bring lifestyle changes in today’s technology-driven centennials by encouraging them and providing them the platform to stay healthy.</p>
            <p class="lead" data-aos="fade-up"><strong>Juniorun is the only timed competitive run for juniors in India.</strong></p>
            <p style="margin-top:22px"><a class="btn pri" data-aos="zoom-in" data-aos-delay="200" href="<?= base_url('/about/juniorun'); ?>">Read More</a></p>
        </div>
        <div data-aos="fade-right">
            <div class="polaroid">
                <img alt="Kids in costumes at the Juniorun Parent-Child Costume Run, a kids running event in Gurgaon" src="<?= base_url('public/frontend/img/').'about_us.jpg'; ?>" height="415"/>
                <em>FIT KID, HEALTHY ADULT</em>
            </div>
        </div>
    </div>
</section>

<section class="ks" aria-label="Juniorun in numbers">
    <div class="wrap">
        <div class="stbar" data-aos="fade-up">
            <div class="st">
                <b data-count="43000" data-suf="+">43000+</b>
                <span>Kids &amp; parents</span>
            </div>
            <div class="st">
                <b data-count="10" data-suf="+">10+</b>
                <span>Editions</span>
            </div>
            <div class="st">
                <b data-count="3" data-suf="">03</b>
                <span>Cities</span>
            </div>
            <div class="st">
                <b data-count="1" data-suf="">01</b> <span>Big goal</span>
                <span>healthier, happier kids</span>
            </div>
        </div>
    </div>
</section>

<!-- 
// Race Categories Section    
<section class="soft" id="categories">
    <div class="wrap">
        <p class="km" data-aos="fade-up">Race day</p>
        <h2 data-aos="fade-up">Race Categories</h2>
        <p class="lead" data-aos="fade-up">Each card shows the category name, distance and age group.</p>
        <div class="bibs">
            <div class="bib" data-aos="fade-up">
                <span class="t">Category 1</span>
                <h3>Category 1</h3>
                <p class="m">Name, distance and age group to be confirmed</p>
                <a class="btn pri" href="#register">Register Now</a>
            </div>
            <div class="bib" data-aos="fade-up" data-aos-delay="150">
                <span class="t">Category 2</span>
                <h3>Category 2</h3>
                <p class="m">Name, distance and age group to be confirmed</p>
                <a class="btn pri" href="#register">Register Now</a>
            </div>
            <div class="bib" data-aos="fade-up" data-aos-delay="300">
                <span class="t">Category 3</span>
                <h3>Category 3</h3>
                <p class="m">Name, distance and age group to be confirmed</p>
                <a class="btn pri" href="#register">Register Now</a>
            </div>
        </div>
        <p class="note" data-aos="fade-up">Category names, distances and age groups will be added once the Juniorun team confirms them.</p>
    </div>
</section> -->

<section class="band" id="fit">
    <div class="wrap two">
        <div>
            <p class="km" data-aos="fade-up">The heartbeat of Juniorun</p>
            <h2 data-aos="fade-up">Fit Kid, Healthy Adult</h2>
            <p>This philosophy celebrates movement, confidence and healthy habits. Every stride builds a stronger child, every finish line celebrates achievement, and every young runner becomes part of something greater than themselves.</p>
            <p>Fit Kid, Healthy Adult is where children are inspired to move more, families come together, and healthy habits begin early.</p>
        </div>
        <div data-aos="fade-left">
            <div class="polaroid r">
                <img alt="Fit kid and parent in costume at a Juniorun finish line" src="<?= base_url('public/frontend/img/').'fit_kid.jpg'; ?>"/>
                <em>Fit kid, healthy adult</em>
            </div>
        </div>
    </div>
</section>

<section class="ways" id="ways" aria-label="Race distances">
    <div class="wrap">
        <div class="whead">
            <div>
                <p class="km" data-aos="fade-up">Find their distance</p>
                <h2 data-aos="fade-up">Four ways to run.</h2>
            </div>
        </div>
        <div class="wgrid">
            <div data-aos="fade-up" data-aos-delay="0">
                <a class="way" href="#categories">
                    <div class="wimg">
                        <img src="<?= base_url('public/frontend/img/').'category_1.webp'; ?>" alt="Kids in costumes at the Juniorun Costume Run" loading="lazy" style="object-position:center 22%">
                    </div>
                    <div class="wtxt">
                        <h3>Costume Run</h3>
                        <p>A joyful, non-timed celebration of movement.</p>
                    </div>
                </a>
            </div>
            <div data-aos="fade-up" data-aos-delay="120">
                <a class="way" href="#categories">
                    <div class="wimg">
                        <img src="<?= base_url('public/frontend/img/').'category_2.webp'; ?>" alt="Children running together at the start of a Juniorun race" loading="lazy" style="object-position:center 55%">
                    </div>
                    <div class="wtxt">
                        <h3>The Starters · 3 KM</h3>
                        <p>A first step into the excitement of running.</p>
                    </div>
                </a>
            </div>
            <div data-aos="fade-up" data-aos-delay="240">
                <a class="way" href="#categories">
                    <div class="wimg">
                        <img src="<?= base_url('public/frontend/img/').'category_3.webp'; ?>" alt="Children in race bibs running along the red carpet" loading="lazy" style="object-position:center 35%">
                    </div>
                    <div class="wtxt">
                        <h3>The Edge · 5 KM</h3>
                        <p>For young runners ready for a bigger challenge.</p>
                    </div>
                </a>
            </div>
            <div data-aos="fade-up" data-aos-delay="360">
                <a class="way" href="#categories">
                    <div class="wimg">
                        <img src="<?= base_url('public/frontend/img/').'category_4.webp'; ?>" alt="Young runners at a stadium start line during Juniorun" loading="lazy" style="object-position:center 60%">
                    </div>
                    <div class="wtxt">
                        <h3>The Champs · 10 KM</h3>
                        <p>A competitive distance for confident young athletes.</p>
                    </div>
                </a>
            </div>
         </div>
    </div>
</section>

<section aria-label="Kids running event photos" style="padding:50px 0 82px">
    <div class="wrap">
        <div class="gal">
            <figure>
                <img alt="Families with toddlers at a Juniorun kids run" data-aos="zoom-in" loading="lazy" src="<?= base_url('public/frontend/img/').'kids_running_banner.jpg'; ?>"/>
                <figcaption>Starting young</figcaption>
            </figure>
            <figure>
                <img alt="Kids showing off their first finisher medals" data-aos="zoom-in" data-aos-delay="150" loading="lazy" src="<?= base_url('public/frontend/img/').'kids_running_banner_2.jpg'; ?>"/>
                <figcaption>First medals</figcaption>
            </figure>
            <figure>
                <img alt="Children at the start of a timed kids run" data-aos="zoom-in" data-aos-delay="300" loading="lazy" src="<?= base_url('public/frontend/img/').'kids_running_banner_3.jpg'; ?>"/>
                <figcaption>The Starters</figcaption>
            </figure>
        </div>
    </div>
</section>

<section class="soft evs" id="events">
  <div class="wrap">
    <!-- tabs and "View All" work with plain CSS (radio and checkbox), no JavaScript -->
    <input type="radio" name="evtab" id="tabUp" class="evt-r" checked>
    <input type="radio" name="evtab" id="tabDone" class="evt-r">
    <input type="checkbox" id="evAll" class="evt-r">
    <div class="evs-head">
      <div><p class="km" data-aos="fade-up">Kids running events</p>
        <h2 class="h-up" data-aos="fade-up">Register for<br>Upcoming Events</h2><h2 class="h-done">Register for<br>Completed Events</h2></div>
      <div class="evs-side" data-aos="fade-up" data-aos-delay="120">
        <label for="evAll" class="viewall"><span class="v-more">View All</span><span class="v-less">Show less</span></label>
        <div class="evtabs" role="group" aria-label="Event type"><label for="tabUp">Upcoming Events</label><label for="tabDone">Completed Events</label></div>
      </div>
    </div>
    <div class="evlist p-up">

      <article class="evx" data-aos="fade-up" data-aos-delay="0">
        <a class="evx-more" href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>">
            <div class="evx-img">
            <img src="https://cdn.citywoofer.com/events/large/O0eAfCxNCT_1795412816219.jpg" alt="Children at the start line of a Juniorun race" loading="lazy">
            </div>
        </a>
        <div class="evx-txt">
          <a class="evx-more" href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>"><h3>Juniorun Gurgaon 2027</h3></a>
          <p class="evx-meta">
            <span>
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>
              </svg>DLF CyberHub, Gurgaon
            </span>
            <span>
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="3"/>
                <path d="M3 10h18M8 3v4M16 3v4"/>
              </svg>Sunday, 4 April 2027
            </span>
          </p>
          <p class="evx-desc">Juniorun Gurgaon 2027 is India’s only timed competitive run for juniors, coming to Gurgaon. Four races for every young runner: the Costume Run, The Starters, The Edge and The Champs. Registration: 11 January – 15 March 2027.</p>
          <p class="evx-cta">
            <a class="evx-go" href="#register">Registration Open 11 January<!-- Register Now --></a>
            <a class="evx-more" href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>">Event details →</a>
          </p>
        </div>

      </article>
      
      <article class="evx" data-aos="fade-up" data-aos-delay="150">
        <div class="evx-img">
          <img src="https://cdn.citywoofer.com/events/large/JkrZd0VMvO_1785236422404.jpg" alt="Juniorun kids run in New Delhi" loading="lazy">
        </div>
        <div class="evx-txt">
          <h3>Juniorun New Delhi 2027 <small>5th Edition</small></h3>
          <p class="evx-meta">
            <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>To Be Announced<!-- Jawaharlal Nehru Stadium, New Delhi -->
            </span>
            <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>To Be Announced<!-- Sunday, 18 April 2027 --></span>
          </p>
          <p class="evx-desc">The 5th edition of Juniorun New Delhi takes over Jawaharlal Nehru Stadium with real timing, real medals and a family cheering at the finish. Registration: 23 January – 23 March 2027.</p>
          <p class="evx-cta">
            <a class="evx-go" href="#register">To Be Announced<!-- Register Now --></a>
            <a class="evx-more" href="#">Event details →</a>
          </p>
        </div>
      </article>
    </div>
    <div class="evlist p-done">
      <article class="evx" data-aos="fade-up" data-aos-delay="0">
        <div class="evx-img">
          <img src="https://juniorun.com/public/jnevents/images/slider/thanks_to_all_juniorunners_common_banner_website479a8601-54a0-4e08-beae-6d5863fb0da7.jpg" alt="Girls cheering with a trophy at a Juniorun event" loading="lazy">
        </div>
        <div class="evx-txt">
          <h3>Juniorun Gurgaon 2020</h3>
          <p class="evx-meta">
            <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>Gurgaon</span>
            <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>8 February 2020</span>
          </p>
          <p class="evx-desc">A timed kids running event for children of all age groups, with real timing, real medals and a family cheering at the finish.</p>
          <p class="evx-cta"><a class="evx-more" href="https://juniorun.com/events/juniorun-gurgaon-2020">Event details →</a></p>
        </div>
      </article>
      <article class="evx" data-aos="fade-up" data-aos-delay="100">
        <div class="evx-img">
          <img src="https://juniorun.com/public/jnevents/images/slider/tenka to all-1.jpg" alt="Children running along the red carpet at Juniorun" loading="lazy">
        </div>
        <div class="evx-txt">
          <h3>Juniorun New Delhi, 4th Edition</h3>
          <p class="evx-meta">
            <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>New Delhi</span>
            <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>6 October 2019</span>
          </p>
          <p class="evx-desc">A timed kids running event for children of all age groups, with real timing, real medals and a family cheering at the finish.</p><p class="evx-cta"><a class="evx-more" href="https://juniorun.com/events/juniorun-new-delhi-4th-edition">Event details →</a></p>
        </div>
      </article>
      <article class="evx" data-aos="fade-up" data-aos-delay="200">
        <div class="evx-img">
          <img src="https://juniorun.com/public/jnevents/images/slider/Thanks to all juniorunners common Banner 1.jpg" alt="Kids in costumes at a Juniorun event" loading="lazy">
        </div>
        <div class="evx-txt">
          <h3>Juniorun Jaipur, 4th Edition</h3>
          <p class="evx-meta">
            <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>Jaipur</span>
            <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>18 August 2019</span>
          </p>
          <p class="evx-desc">A timed kids running event for children of all age groups, with real timing, real medals and a family cheering at the finish.</p><p class="evx-cta">
            <a class="evx-more" href="https://juniorun.com/events/juniorun-jaipur-4th-edition18th-aug-2019">Event details →</a>
          </p>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- <section class="soft" id="events">
    <div class="wrap">
        <div class="head">
            <div>
                <p class="km" data-aos="fade-up">Kids running events</p>
                <h2 data-aos="fade-up">Juniorun Events</h2>
                <p class="lead" data-aos="fade-up">Next edition and past Juniorun events in Gurgaon, New Delhi and Jaipur.</p>
            </div>
            <a class="btn pri" data-aos="zoom-in" data-aos-delay="200" href="#events">View All Events</a>
        </div>
        <div class="bibs">
            <div class="bib ghost" data-aos="fade-up">
                <span class="t">Next edition</span>
                <h3>Juniorun Gurgaon 2027</h3>
                <p class="m">Sunday, 4 April 2027 Next edition dates coming soon. Call 98186 16017.</p>
                <a class="btn pri" href="#register">Registration opens 11 January</a>
            </div>
            <div class="bib" data-aos="fade-up" data-aos-delay="150">
                <span class="t">1st Edition</span>
                <h3>Juniorun Gurgaon 2020</h3>
                <p class="m">Sunday, 8 Feb 2020 · Gurgaon</p>
                <a class="btn" href="https://juniorun.com/events/juniorun-gurgaon-2020">Event details</a>
            </div>
            <div class="bib" data-aos="fade-up" data-aos-delay="300">
                <span class="t">4th Edition</span>
                <h3>Juniorun New Delhi, 4th Edition</h3>
                <p class="m">6 October 2019 · New Delhi</p>
                <a class="btn" href="https://juniorun.com/events/juniorun-new-delhi-4th-edition">Event details</a>
            </div>
            <div class="bib" data-aos="fade-up">
                <span class="t">4th Edition</span>
                <h3>Juniorun Jaipur, 4th Edition</h3>
                <p class="m">18 August 2019 · Jaipur</p>
                <a class="btn" href="https://juniorun.com/events/juniorun-jaipur-4th-edition18th-aug-2019">Event details</a>
            </div>
            <div class="bib" data-aos="fade-up" data-aos-delay="150">
                <span class="t">Season 4</span>
                <h3>Junior Duathlon Season 4</h3>
                <p class="m">3 February 2019 · Powered by Juniorun</p>
                <a class="btn" href="https://juniorun.com/events/junior-duathlon-season-4-powered-by-juniorun">Event details</a>
            </div>
            <div class="bib" data-aos="fade-up" data-aos-delay="300">
                <span class="t">3rd Edition</span>
                <h3>Juniorun New Delhi, 3rd Edition</h3>
                <p class="m">14 October 2018 · New Delhi</p>
                <a class="btn" href="https://juniorun.com/events/juniorun-new-delhi-2018">Event details</a>
            </div>
            <div class="bib" data-aos="fade-up">
                <span class="t">3rd Edition</span>
                <h3>Juniorun Jaipur, 3rd Edition</h3>
                <p class="m">19 August 2018 · Jaipur</p>
                <a class="btn" href="https://juniorun.com/events/juniorun-jaipur-2018-">Event details</a>
            </div>
        </div>
    </div>
</section> -->

<!-- <section id="runners">
    <div class="wrap">
        <p class="km" data-aos="fade-up">For parents</p>
        <h2 data-aos="fade-up">Runners Information</h2>
        <p class="lead" data-aos="fade-up">We encourage you to read all the event information carefully, as understanding the race details is just as important to your child’s race day experience as the training and preparation leading up to it.</p>
        <div class="pill" style="grid-template-columns:repeat(3,1fr)">
            <a class="card" data-aos="fade-up" href="#runners" style="text-decoration:none">
                <div class="b">
                    <span aria-hidden="true" class="ic">🏁</span>
                    <h3>Race Day Information</h3>
                    <p>Flag-off times, reporting time and cut-offs.</p>
                </div>
            </a>
            <a class="card" data-aos="fade-up" data-aos-delay="150" href="#runners" style="text-decoration:none">
                <div class="b">
                    <span aria-hidden="true" class="ic">🎽</span>
                    <h3>Kit Collection</h3>
                    <p>How to collect your child’s number and T-shirt.</p>
                </div>
            </a>
            <a class="card" data-aos="fade-up" data-aos-delay="300" href="#runners" style="text-decoration:none">
                <div class="b">
                    <span aria-hidden="true" class="ic">🗺️</span>
                    <h3>Route Maps</h3>
                    <p>Coming Soon</p>
                </div>
            </a>
            <a class="card" data-aos="fade-up" href="#runners" style="text-decoration:none">
                <div class="b">
                    <span aria-hidden="true" class="ic">📘</span>
                    <h3>Race Guide</h3>
                    <p>Coming Soon</p>
                </div>
            </a>
            <a class="card" data-aos="fade-up" data-aos-delay="150" href="#runners" style="text-decoration:none">
                <div class="b">
                    <span aria-hidden="true" class="ic">🏅</span>
                    <h3>Results &amp; Certificates</h3>
                    <p>Coming Soon</p>
                </div>
            </a>
            <a class="card" data-aos="fade-up" data-aos-delay="300" href="#runners" style="text-decoration:none">
                <div class="b">
                    <span aria-hidden="true" class="ic">❓</span>
                    <h3>FAQs</h3>
                    <p>Answers to common questions about the kids running event.</p>
                </div>
            </a>
        </div>
    </div>
</section> -->

<section id="parents">
    <div class="wrap">
        <p class="km" data-aos="fade-up">Parents and schools</p>
        <h2 data-aos="fade-up">For Parents and Schools</h2>
        <div class="pill" style="grid-template-columns:repeat(3,1fr);display:grid;">
            <div class="card" data-aos="fade-up">
                <div class="b">
                    <span aria-hidden="true" class="ic">🛡️</span>
                    <h3>Safe and supervised</h3>
                    <p>Every child takes part with a parent's or guardian's consent. Check-in and safety details will be shared before race day.</p>
                </div>
            </div>
            <div class="card" data-aos="fade-up" data-aos-delay="150">
                <div class="b">
                    <span aria-hidden="true" class="ic">🏫</span>
                    <h3>Schools and Groups</h3>
                    <p>For school, club and group registrations, write to us at <a href="mailto:juniorungrr@gmail.com">juniorungrr@gmail.com.</a></p>
                    <!-- <div style="padding-top:10px">
                        <a class="btn pri" href="https://wa.me/919818616017">WhatsApp us</a>
                    </div> -->
                </div>
            </div>
            <div class="card" data-aos="fade-up" data-aos-delay="300">
                <div class="b">
                    <span aria-hidden="true" class="ic">🎂</span>
                    <h3>Age Rule</h3>
                    <p>Age is counted on race day. Costume Run: under 12, with a parent. 3 KM: 4-15. 5 KM: 8-18. 10 KM: 12-18.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- <section class="soft" id="more">
    <div class="wrap">
        <p class="km" data-aos="fade-up">Know more</p>
        <h2 data-aos="fade-up">More from Juniorun</h2>
        <div class="train" style="grid-template-columns:repeat(5,1fr)">
            <div data-aos="zoom-in-up">
                <h3>About GRR</h3>
                <p>The team behind Juniorun</p>
                <a href="#">Know more →</a>
            </div>
            <div data-aos="zoom-in-up" data-aos-delay="150">
                <h3>Boot Camps</h3>
                <p>Kids boot camp</p>
                <a href="#contact">Know more →</a>
            </div>
            <div data-aos="zoom-in-up" data-aos-delay="300">
                <h3>Run with Sid</h3>
                <p>Run with Sid sessions</p>
                <a href="#contact">Know more →</a>
            </div>
            <div data-aos="zoom-in-up">
                <h3>Communities</h3>
                <p>Running communities</p>
                <a href="#contact">Know more →</a>
            </div>
            <div data-aos="zoom-in-up" data-aos-delay="150">
                <h3>Merchandise</h3>
                <p>Juniorun merchandise</p>
                <a href="#contact">Know more →</a>
            </div>
        </div>
    </div>
</section> -->

<!-- <div class="finish"></div> -->

<section class="final" id="register">
    <div class="wrap">
        <!-- <div class="pic">
            <img alt="Kids at the Juniorun New Delhi start" data-aos="zoom-in" loading="lazy" src="<?= base_url('public/frontend/img/').'book-slot-banner.jpg'; ?>"/>
            
            <img alt="Children racing to the Juniorun finish line" data-aos="zoom-in" data-aos-delay="150" loading="lazy" src="<?= base_url('public/frontend/img/').'book-slot-banner_2.jpg'; ?>"/>
            
            <img alt="School champions celebrating with a trophy" data-aos="zoom-in" data-aos-delay="300" loading="lazy" src="<?= base_url('public/frontend/img/').'book-slot-banner_3.jpg'; ?>"/>
        </div> -->
        <h3 data-aos="fade-up">Juniorun is an intellectual property of GRR Salubrity and Events Pvt. Ltd.</h3>
        <!-- <p class="lead" data-aos="fade-up" style="margin:18px 0 0;color:#EDE9FA">Next edition dates coming soon. Call 98186 16017.</p> -->
        <!-- <div class="cta"><a class="btn ye" data-aos="zoom-in" data-aos-delay="200" href="#register">Register Now</a></div> -->
    </div>
</section>

<!-- <section id="sponsors" style="padding:44px 0">
    <div class="wrap">
        <p class="km" data-aos="fade-up">Sponsors and Partners</p>
    </div>
    <div aria-label="Sponsors and partners logos, to be provided" class="logos">
        <div>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
            <span>Partner logo</span>
        </div>
    </div>
</section> -->

<section class="dark" id="organiser">
    <div class="wrap">
        <p class="km" data-aos="fade-up">Organiser</p>
        <h2 data-aos="fade-up">GRR Salubrity and Events Pvt Ltd</h2>
        <p class="lead" data-aos="fade-up" style="text-transform:uppercase;letter-spacing:1px;font-weight:700">Your premier destination for unforgettable running experiences</p>
        <details class="f" data-aos="fade-up" style="margin-top:22px;background:#251F55;border-color:#FFF7E3">
            <summary>About the organiser</summary>
            <p style="color:#C9C4E4">At GRR Salubrity and Events Pvt Ltd, we bring over 13 years of specialized experience in end-to-end running events and marathon management, with a proven track record of executing over 200+ significant running events. This extensive experience has equipped us with comprehensive capabilities across all critical aspects of event conceptualisation, planning and execution.</p>
            <p style="color:#C9C4E4">We've partnered with prominent organizations like RedTape, Decathlon, and Google, and managed large-scale district-level events with up to 30,000 participants. Beyond our expertise as seasoned marathon organizers, we bring a unique advantage - our vast and engaged running community, built over years, fuels our strong social media presence, enabling effective event promotion and driving registrations. By partnering with us, you'll benefit from our extensive reach and connection with runners, amplifying event visibility and participation.</p>
        </details>
        <p style="margin-top:22px"><a class="btn ye" data-aos="zoom-in" data-aos-delay="200" href="http://www.gurgaonroadrunners.com/">Read More: About GRR</a></p>
    </div>
</section>
<?= $this->endSection(); ?>