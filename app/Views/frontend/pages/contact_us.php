<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content'); ?>

<section class="ab-hero">
    <div class="wrap">
        <p class="stk" data-aos="fade-up">Say hello</p>
        <h1 data-aos="fade-up" data-aos-delay="100">Contact Us</h1>
        <p class="sub" data-aos="fade-up" data-aos-delay="200">Questions about a race, registration or your child’s first run? Send us a note.</p>
    </div>
</section>

<section class="ct-sec">
    <div class="wrap ctg">
        <div class="cti">
            <div class="ctc" data-aos="fade-up">
                <span aria-hidden="true">✉️</span>
                <h2>Email</h2>
                <a class="mail" href="mailto:juniorungrr@gmail.com">juniorungrr@gmail.com</a>
            </div>

            <div class="ctc" data-aos="fade-up" data-aos-delay="150">
                <span aria-hidden="true">💬</span>
                <h2>Social media</h2>
                <div class="scs">
                    <a class="sc" href="https://www.facebook.com/Juniorun2016/" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3c-2.8 0-4 1.7-4 4v2H7v4h3v8h4v-8h3l1-4h-4V8.6c0-.4.2-.6.6-.6z"/></svg><span>Facebook</span></a>

                    <a class="sc" href="https://www.instagram.com/juniorungrr/" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg><span>Instagram</span></a>
                    <!-- X / Twitter: add the official profile URL, then change this <span> to <a class="sc" href="..." target="_blank" rel="noopener"> -->

                    <span class="sc off"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M4 4l16 16M20 4L4 20"/></svg><span>X / Twitter</span><em>Coming soon</em></span>
                </div>
            </div>
        </div>

        <div class="ctf" data-aos="fade-left">
            <h2>Send us an enquiry</h2>
            <form id="cf" action="mailto:juniorungrr@gmail.com" method="post" enctype="text/plain" novalidate>
                <label for="cn">Your Name</label><input id="cn" name="Name" type="text" autocomplete="name" required>
                <label for="ce">Your Email</label><input id="ce" name="Email" type="email" autocomplete="email" required>
                <label for="cr">Choose your run</label>
                <select id="cr" name="Run">
                    <option value="">Choose your run</option>
                    <option>Costume Run</option>
                    <option>The Starters</option>
                    <option>The Edge</option>
                    <option>The Champs</option>
                </select>
                <label for="cm">Your Message</label>
                <textarea id="cm" name="Message" rows="5" required></textarea>
                <button class="btn pri" type="submit">Send</button>
                <p id="cs" class="cs" role="status" aria-live="polite"></p>
            </form>
            <p class="news">Be the first to receive Juniorun news and offers.</p>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>