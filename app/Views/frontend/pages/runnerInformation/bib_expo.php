<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content'); ?>

<section class="ab-hero">
    <div class="wrap">
        <p class="crumb2" data-aos="fade-up"><a href="juniorun-homepage-kids.html#events">Events</a> / <a href="juniorun-gurgaon-2027.html">Juniorun Gurgaon 2027</a> / Bib Expo</p>
        <p class="stk" data-aos="fade-up">Bib Expo</p>
        <h1 data-aos="fade-up" data-aos-delay="100">Collect Your Running Number &amp; T-shirt</h1>
        <p class="sub" data-aos="fade-up" data-aos-delay="200">Juniorun Gurgaon 2027</p>
    </div>
</section>

<nav class="esn" aria-label="Juniorun Gurgaon 2027 pages">
    <div class="wrap esn-in">
        <a class="esn-ev" href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>">Overview</a>
        <div class="esn-tabs"></div>
        <details class="esn-jump">
            <summary>RUNNER INFORMATION</summary>
            <nav aria-label="On this page">
                <a href="<?= base_url('/events/juniorun-gurgaon-2027/bib-expo'); ?>">Bib Expo</a>
                <a href="<?= base_url('/events/juniorun-gurgaon-2027/race-day-information'); ?>">Race Day Info</a>
                <a href="<?= base_url('/events/juniorun-gurgaon-2027/faqs'); ?>">FAQs</a>
            </nav>
        </details>
    </div>
</nav>

<section class="bx-info">
    <div class="wrap">
        <div class="bxg">
            <div data-aos="fade-up" data-aos-delay="0">
                <div class="bxc">
                    <span aria-hidden="true">📅</span>
                    <h3>Dates</h3>
                    <p>Friday, 2 April and Saturday, 3 April 2027</p>
                </div>
            </div>
            <div data-aos="fade-up" data-aos-delay="120">
                <div class="bxc">
                    <span aria-hidden="true">⏰</span>
                    <h3>Timing</h3>
                    <p>12:00 PM to 7:00 PM on both days</p>
                </div>
            </div>
            <div data-aos="fade-up" data-aos-delay="240">
                <div class="bxc">
                    <span aria-hidden="true">📍</span>
                    <h3>Venue</h3>
                    <p>Decathlon Sports, CyberHub, Gurgaon <a class="mapl" href="https://www.google.com/maps/search/?api=1&query=Decathlon+Sports+CyberHub+Gurgaon" target="_blank" rel="noopener">View on Google Maps</a></p>
                </div>
            </div>
        </div>
        <p class="bxn" data-aos="fade-up">The main race venue remains DLF CyberHub, Gurgaon.</p>
    </div>
</section>

<section class="bx-notes soft">
    <div class="wrap">
        <p class="km" data-aos="fade-up">Important Note</p>
        <h2 data-aos="fade-up">Before you head to the expo</h2>
        <ol class="nl">
            <li data-aos="fade-up">A maximum of two bibs per person will be issued at the counter.</li>
            <li data-aos="fade-up">A group bib pickup counter will be available for schools and groups. Waiting time depends on crowd flow at the expo. Carry an authorisation letter, valid ID proof and the registration confirmation email.</li>
            <li data-aos="fade-up">Show the email or SMS containing your bib number. Registration details on SMS, email or WhatsApp are also accepted.</li>
            <li data-aos="fade-up">Carry original photo ID proof (showing photograph, gender and date of birth).</li>
            <li data-aos="fade-up">No race category changes are allowed.</li>
            <li data-aos="fade-up">No T-shirt exchange is allowed. No race-day T-shirt will be couriered to anyone, before or after the event.</li>
            <li data-aos="fade-up">Participants will not be allowed on race day without their bib.</li>
            <li data-aos="fade-up">Running numbers and T-shirts will not be posted to any address, and will not be handed over after the declared closing hours of the expo.</li>
            <li data-aos="fade-up">If you cannot collect your bib, you may authorise someone to collect it for you.</li>
            <li data-aos="fade-up">The representative must carry a signed authorisation letter from the registered runner, a soft copy of the registration confirmation with bib number (email, SMS or WhatsApp) and a soft copy of the participant’s ID proof.</li>
        </ol>

        <div class="alert" data-aos="zoom-in">
            <span aria-hidden="true">⚠️</span>
            <p><strong>NOTE:</strong> Bib and T-shirt will not be distributed on race day.</p>
        </div>
    </div>
</section>

<section class="bx-get">
    <div class="wrap">
        <div class="getc" data-aos="fade-up">
            <p class="lbl2">Get your bib number</p>
            <h2>Find your running number</h2>
            <p>Enter your Citywoofer booking number and the mobile number used at registration.</p>
            <!-- Replace the href below with the exact Citywoofer bib lookup page for this event. -->
            <a class="btn pri" href="https://www.citywoofer.com/" target="_blank" rel="noopener">Click here</a>
        </div>
    </div>
</section>

<section class="epn" aria-label="More event pages">
    <div class="wrap epn-in">
        <!-- <a class="epn-c" href="#"><small>← Previous</small><b>Overview</b></a> -->
        <a class="epn-b" href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>"><small>← Back to</small><b>Event overview</b></a>
        <a class="epn-c epn-r" href="<?= base_url('/events/juniorun-gurgaon-2027/race-day-information'); ?>"><small>Next →</small><b>Race Day Information</b></a>
    </div>
</section>

<?= $this->endSection(); ?>