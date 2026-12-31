<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content'); ?>

<section class="ab-hero">
    <div class="wrap">
        <p class="stk" data-aos="fade-up">Jaipur, New Delhi, Gurgaon</p>
        <h1 data-aos="fade-up" data-aos-delay="100">Juniorun Events</h1>
        <p class="sub" data-aos="fade-up" data-aos-delay="200">Every upcoming and past Juniorun event held in cities.</p>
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
        <article class="evx" data-aos="fade-up" data-aos-delay="150">
            <a class="evx-more" href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>">
                <div class="evx-img">
                    <img src="https://cdn.citywoofer.com/events/large/JkrZd0VMvO_1785236422404.jpg" alt="Juniorun kids run in New Delhi" loading="lazy">
                </div>
            </a>
            <div class="evx-txt">
            <h3><a class="evx-more" href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>">Juniorun Gurgaon 2027</a> <small>2nd Edition</small></h3>
            <p class="evx-meta">
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>DLF Cyber Hub, Gurgaon
                </span>
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>Sunday, 18 April 2027</span>
            </p>
            <p class="evx-desc">The 2nd edition of Juniorun Gurgaon takes over DLF Cyber Hub with real timing, real medals and a family cheering at the finish.</p>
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
            <h3>Juniorun Jaipur 2027 <small>5th Edition</small></h3>
            <p class="evx-meta">
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>To Be Announced <!-- Jawaharlal Nehru Stadium, New Delhi -->
                </span>
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>To Be Announced <!-- Sunday, 18 April 2027 --></span>
            </p>
            <p class="evx-desc">The 5th edition of Juniorun New Delhi takes over Jawaharlal Nehru Stadium with real timing, real medals and a family cheering at the finish. Registration: 23 January – 23 March 2027.</p>
            <p class="evx-cta">
                <a class="evx-go" href="#register">To Be Announced<!-- Register Now --></a>
                <!-- <a class="evx-more" href="juniorun-new-delhi-2027.html">Event details →</a> -->
            </p>
            </div>
        </article>
    </div>

    <div class="evlist p-done">
        <article class="evx" data-aos="fade-up" data-aos-delay="100">
            <div class="evx-img">
            <img src="https://juniorun.com/public/jnevents/images/slider/thanks_to_all_juniorunners_common_banner_website479a8601-54a0-4e08-beae-6d5863fb0da7.jpg" alt="Children running along the red carpet at Juniorun" loading="lazy">
            </div>
            <div class="evx-txt">
            <h3>Juniorun Gurgaon 2020 <small>1st Edition</small></h3>
            <p class="evx-meta">
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>Kunskapsskolan International, Gurgaon</span>
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>8 Feburary 2020</span>
            </p>
            <p class="evx-desc">A timed kids running event for children of all age groups, with real timing, real medals and a family cheering at the finish.</p><p class="evx-cta"><a class="evx-more" href="https://juniorun.com/events/juniorun-Gurgaon-edition">Event details →</a></p>
            </div>
        </article>
        <article class="evx" data-aos="fade-up" data-aos-delay="100">
            <div class="evx-img">
            <img src="https://juniorun.com/public/jnevents/images/slider/Thanks to all juniorunners common Banner 1.jpg" alt="Children running along the red carpet at Juniorun" loading="lazy">
            </div>
            <div class="evx-txt">
            <h3>Juniorun Jaipur, 4th Edition</h3>
            <p class="evx-meta">
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>Sawai Mansingh Stadium, Jaipur</span>
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>18 August 2019</span>
            </p>
            <p class="evx-desc">A timed kids running event for children of all age groups, with real timing, real medals and a family cheering at the finish.</p><p class="evx-cta"><a class="evx-more" href="https://juniorun.com/events/juniorun-new-delhi-4th-edition">Event details →</a></p>
            </div>
        </article>
        <article class="evx" data-aos="fade-up" data-aos-delay="200">
            <div class="evx-img">
            <img src="https://juniorun.com/public/jnevents/images/slider/Fb_Websaid.jpg" alt="Kids in costumes at a Juniorun event" loading="lazy">
            </div>
            <div class="evx-txt">
            <h3>Juniorun Jaipur, 3rd Edition</h3>
            <p class="evx-meta">
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>Sawai Mansingh Stadium, Jaipur</span>
                <span><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>19 August 2018</span>
            </p>
            <p class="evx-desc">A timed kids running event for children of all age groups, with real timing, real medals and a family cheering at the finish.</p><p class="evx-cta">
                <a class="evx-more" href="https://juniorun.com/events/juniorun-jaipur-4th-edition18th-aug-2019">Event details →</a>
            </p>
            </div>
        </article>
    </div>
  </div>
</section>

<?= $this->endSection(); ?>