<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content'); ?>

<section class="ab-hero">
    <div class="wrap">
        <p class="crumb2" data-aos="fade-up"><a href="juniorun-homepage-kids.html#events">Events</a> / <a href="juniorun-gurgaon-2027.html">Juniorun Gurgaon 2027</a> / Race Day Information</p>
        <p class="stk" data-aos="fade-up">Race Day</p>
        <h1 data-aos="fade-up" data-aos-delay="100">Race Day Information</h1>
        <p class="sub" data-aos="fade-up" data-aos-delay="200">Sunday, 4 April 2027 · DLF CyberHub, Gurgaon</p>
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

<section class="rd-times">
    <div class="wrap">
        <div class="rdg">
            <div data-aos="fade-up" data-aos-delay="0">
                <div class="rdt">
                    <h3>Flag-off Time Table</h3>
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Race Category</th>
                                <th scope="col">Flag-off Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Costume Run</td>
                                <td><span class="tbc">7:45 AM</span></td>
                            </tr>
                            <tr>
                                <td>The Starters · 3 KM</td>
                                <td><span class="tbc">7:10 AM</span></td>
                            </tr>
                            <tr>
                                <td>The Edge · 5 KM</td>
                                <td><span class="tbc">6:50 AM</span></td>
                            </tr>
                            <tr>
                                <td>The Champs · 10 KM</td>
                                <td><span class="tbc">6:30 AM</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div data-aos="fade-up" data-aos-delay="150">
                <div class="rdt">
                    <h3>Cut-off Time Table</h3>
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Race Category</th>
                                <th scope="col">Cut-off Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Costume Run</td>
                                <td><span class="tbc">-</span></td>
                            </tr>
                            <tr>
                                <td>The Starters · 3 KM</td>
                                <td><span class="tbc">-</span></td>
                            </tr>
                            <tr>
                                <td>The Edge · 5 KM</td>
                                <td><span class="tbc">-</span></td>
                            </tr>
                            <tr>
                                <td>The Champs · 10 KM</td>
                                <td><span class="tbc">-</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="rd-note" data-aos="zoom-in">
            <span aria-hidden="true">⏰</span>
            <p><strong>NOTE:</strong> Reporting time is one hour prior to the flag-off time.</p>
        </div>
    </div>
</section>

<section class="rd-fac soft">
    <div class="wrap">
        <p class="km" data-aos="fade-up">Facilities at the event venue</p>
        <h2 data-aos="fade-up">Here to help you all day</h2>
        <div class="fzg">
            <div data-aos="zoom-in" data-aos-delay="0">
                <div class="fz">
                    <span aria-hidden="true">💧</span>
                    <h3>Hydration Zone</h3>
                </div>
            </div>
            <div data-aos="zoom-in" data-aos-delay="80">
                <div class="fz">
                    <span aria-hidden="true">⛑️</span>
                    <h3>Medical Zone</h3>
                </div>
            </div>
            <div data-aos="zoom-in" data-aos-delay="160">
                <div class="fz">
                    <span aria-hidden="true">🧘</span>
                    <h3>Recovery Zone</h3>
                </div>
            </div>
            <div data-aos="zoom-in" data-aos-delay="240">
                <div class="fz">
                    <span aria-hidden="true">🚻</span>
                    <h3>Chemical Toilets</h3>
                </div>
            </div>
            <div data-aos="zoom-in" data-aos-delay="320">
                <div class="fz">
                    <span aria-hidden="true">🎒</span>
                    <h3>Baggage Counter</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rd-info">
    <div class="wrap">
        <p class="km" data-aos="fade-up">Good to know</p>
        <h2 data-aos="fade-up">Before you arrive</h2>

        <div class="rdi">
            <div data-aos="fade-up">
                <article class="ic">
                    <span aria-hidden="true">🎒</span>
                    <h3>Important Note: Baggage</h3>
                    <p>We strongly recommend that participants do not carry baggage. If you bring belongings, keep them in your vehicle where possible. A baggage room is available, subject to size and weight limits. The organiser is not responsible for loss or damage. All baggage is screened for security, so please do not leave valuable or fragile items in your bag.</p>
                </article>
            </div>

            <div data-aos="fade-up" data-aos-delay="150">
                <article class="ic">
                    <span aria-hidden="true">🚗</span>
                    <h3>Participant vehicle entry</h3>
                    <p>Please carpool with other families and park properly. Do not leave valuables in your car. The organiser is not responsible for any loss or damage.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="epn" aria-label="More event pages">
    <div class="wrap epn-in">
        <a class="epn-c" href="<?= base_url('/events/juniorun-gurgaon-2027/bib-expo'); ?>"><small>← Previous</small><b>Bib Expo</b></a>
        <a class="epn-b" href="<?= base_url('/events/juniorun-gurgaon-2027'); ?>"><small>Back to</small><b>Event overview</b></a>
        <a class="epn-c epn-r" href="<?= base_url('/events/juniorun-gurgaon-2027/faqs'); ?>"><small>Next →</small><b>FAQs</b></a>
    </div>
</section>

<?= $this->endSection(); ?>