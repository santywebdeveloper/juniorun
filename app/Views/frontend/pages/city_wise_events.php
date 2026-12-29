<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content'); ?>

<section class="ab-hero">
    <div class="wrap">
        <p class="stk" data-aos="fade-up">Delhi</p>
        <h1 data-aos="fade-up" data-aos-delay="100">Juniorun New Delhi</h1>
        <p class="sub" data-aos="fade-up" data-aos-delay="200">Every Juniorun event held in New Delhi.</p>
    </div>
</section>

<section class="soft" id="events">
    <div class="wrap">
        <div class="head">
            <div>
                <p class="km" data-aos="fade-up">Kids running events</p>
                <h2 data-aos="fade-up">Juniorun New Delhi Events</h2>
                <p class="lead" data-aos="fade-up">Upcoming and past Juniorun editions in New Delhi.</p>
            </div>
            <a class="btn pri" data-aos="zoom-in" data-aos-delay="200" href="juniorun-homepage-kids.html#register">Register Now</a>
        </div>
        <div class="bibs">
            <div class="bib" data-aos="fade-up" data-aos-delay="0">
                <span class="t">Upcoming</span>
                <h3>Juniorun New Delhi 2027</h3>
                <p class="m">Sunday, 18 April 2027 · Jawaharlal Nehru Stadium, New Delhi</p>
                <p class="m">Registration: 23 January - 23 March 2027</p>
                <a class="btn pri" href="juniorun-homepage-kids.html#register">Register Now</a>
            </div>
            <div class="bib" data-aos="fade-up" data-aos-delay="150">
                <span class="t">4th Edition</span>
                <h3>Juniorun New Delhi, 4th Edition</h3>
                <p class="m">6 October 2019 · Jawaharlal Nehru Stadium, New Delhi</p>
                <p class="m">&nbsp;</p>
                <a class="btn" href="https://juniorun.com/events/juniorun-new-delhi-4th-edition">Event details</a>
            </div>
            <div class="bib" data-aos="fade-up" data-aos-delay="300">
                <span class="t">3rd Edition</span>
                <h3>Juniorun New Delhi, 3rd Edition</h3>
                <p class="m">14 October 2018 · Jawaharlal Nehru Stadium, New Delhi</p>
                <p class="m">&nbsp;</p>
                <a class="btn" href="https://juniorun.com/events/juniorun-new-delhi-2018">Event details</a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>