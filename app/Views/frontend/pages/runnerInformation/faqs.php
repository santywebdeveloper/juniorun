<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content'); ?>

<section class="ab-hero">
    <div class="wrap">
        <p class="crumb2" data-aos="fade-up"><a href="#events">Events</a> / <a href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>">Juniorun Gurgaon 2027</a> / FAQs</p>
        <p class="stk" data-aos="fade-up">FAQs</p>
        <h1 data-aos="fade-up" data-aos-delay="100">Frequently Asked Questions</h1>
        <p class="sub" data-aos="fade-up" data-aos-delay="200">Quick answers for parents and young runners.</p>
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

<section class="fq-sec">
    <div class="wrap fqg">
        <aside class="fqa" data-aos="fade-right">
            <span aria-hidden="true">❓</span>
            <h2>Still have a question?</h2>
            <p>Write to <a href="mailto:juniorungrr@gmail.com">juniorungrr@gmail.com</a> or use our <a href="<?= base_url('contact-us'); ?>">contact form</a>.</p>
        </aside>
        <div class="fql">
            <details class="fq" open data-aos="fade-up">
                <summary><span>What is Juniorun?</span></summary>
                <div class="ans">
                    <p>A multi-city running event exclusively designed for children of all age groups to raise awareness and promote fitness.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>Is Juniorun a timed kids run?</span></summary>
                <div class="ans">
                    <p>Yes. It is the only timed competitive run for juniors in India. The Starters, The Edge and The Champs are timed; the Costume Run is non-timed.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>Which cities has Juniorun been held in?</span></summary>
                <div class="ans">
                    <p>Gurgaon, New Delhi and Jaipur.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>When is the next Juniorun?</span></summary>
                <div class="ans">
                    <p>Juniorun Gurgaon 2027 is planned for Sunday, 4 April 2027 at DLF CyberHub, Gurgaon (working date, to be confirmed).</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>What are the race categories?</span></summary>
                <div class="ans">
                    <p>Costume Run, The Starters, The Edge and The Champs. Distance and age eligibility follow the approved edition race guide.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>What is the registration fee?</span></summary>
                <div class="ans">
                    <p>The working Gurgaon 2027 listing is ₹699 Early Bird and ₹1,399 Regular. Category-specific pricing will be confirmed before publishing.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>What is the minimum age of applicants for all events?</span></summary>
                <div class="ans">
                    <p>Age eligibility varies by category. See the race category rules and the race guide.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>When do registrations begin and end?</span></summary>
                <div class="ans">
                    <p>For Gurgaon 2027: 11 January 2027 to 15 March 2027.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>What are the prizes at Juniorun Gurgaon?</span></summary>
                <div class="ans">
                    <p>Prize money for The Starters, The Edge and The Champs will be announced. The Costume Run is non-timed and has no prize money.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>What does the registration fee cover?</span></summary>
                <div class="ans">
                    <p>See the inclusions shown on the official registration page for your event and category.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>Can I register on the day of the event?</span></summary>
                <div class="ans">
                    <p>No. Registration requests are not accepted after the online registration closing date.</p>
                </div>
            </details>
            <details class="fq" data-aos="fade-up">
                <summary><span>What are the payment modes for registration?</span></summary>
                <div class="ans">
                    <p>The payment options enabled on the official Citywoofer checkout are shown at payment.</p>
                </div>
            </details>
        </div>
    </div>
</section>

<section class="epn" aria-label="More event pages">
    <div class="wrap epn-in two">
        <a class="epn-c" href="<?= base_url('/events/juniorun-gurgaon-2027/race-day-information'); ?>"><small>← Previous</small><b>Race Day Information</b></a>
        <a class="epn-b" href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>"><small>Back to</small><b>Event overview</b></a>
    </div>
</section>

<?= $this->endSection(); ?>