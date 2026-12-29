<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content'); ?>

<section class="ab-hero fk-hero">
    <div class="wrap">
        <p class="stk" data-aos="fade-up">The heartbeat of Juniorun</p>
        <h1 data-aos="fade-up" data-aos-delay="100">Fit Kid. <span>Healthy Adult.</span></h1>
        <p class="sub" data-aos="fade-up" data-aos-delay="200">Fit Kid. Healthy Adult. is where children are inspired to move more, families come together and healthy habits begin early.</p>
        <svg class="hb" viewBox="0 0 1200 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 38H380l20-4 20 4h50l18-30 22 62 20-52 14 18h96l20-6 22 6H1200"/></svg>
        <!-- <a class="btn ye" href="juniorun-homepage-kids.html#register" data-aos="zoom-in" data-aos-delay="300">Register Now</a> -->
    </div>
</section>

<section class="fk-quote">
    <div class="wrap">
        <blockquote data-aos="fade-up">Today's fit kid is tomorrow's healthy adult. We just give them a start line, a finish line and a family to cheer them on.</blockquote>
    </div>
</section>

<section class="ab-story">
    <div class="wrap ab-grid">
        <div>
            <p class="km" data-aos="fade-up">Why Fitness Starts Early</p>
            <h2 data-aos="fade-up">Put the device down. Step outside. Run.</h2>
            <p data-aos="fade-up">Children today spend more time on screens than any generation before them. Juniorun, a running event for children of all age groups, gives them a reason to put the device down, step outside and run. Early movement is the simplest way to start promoting fitness in kids.</p>
        </div>
        <figure class="pf" data-aos="fade-left">
            <div>
                <img src="<?= base_url('public/frontend/img/category_3.webp') ?>" alt="Children in race bibs running together at a Juniorun race" loading="lazy" style="object-position:center 35%">
            </div>
            <figcaption>Move early, move often</figcaption>
        </figure>
    </div>
</section>

<section class="ab-why">
    <div class="wrap">
        <p class="km" data-aos="fade-up">What Running Gives Children</p>
        <h2 data-aos="fade-up">Four things every run gives back</h2>
        <div class="g4">
            <div data-aos="fade-up" data-aos-delay="0">
                <div class="gc">
                    <span aria-hidden="true">💪</span>
                    <h3>Fitness</h3>
                    <p>Running builds stamina and strength in a simple, joyful way.</p>
                </div>
            </div>
            <div data-aos="fade-up" data-aos-delay="120">
                <div class="gc">
                    <span aria-hidden="true">🌱</span>
                    <h3>Healthy habits</h3>
                    <p>Children who enjoy moving are more likely to stay active as adults.</p>
                </div>
            </div>
            <div data-aos="fade-up" data-aos-delay="240">
                <div class="gc">
                    <span aria-hidden="true">🌟</span>
                    <h3>Confidence</h3>
                    <p>Finishing a timed race gives a real sense of achievement.</p>
                </div>
            </div>
            <div data-aos="fade-up" data-aos-delay="360">
                <div class="gc">
                    <span aria-hidden="true">👨‍👩‍👧</span>
                    <h3>Family time</h3>
                    <p>A race day is a day out for the whole family.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ab-story">
    <div class="wrap ab-grid">
        <figure class="pf r" data-aos="fade-right">
            <div>
                <img src="<?= base_url('public/frontend/img/about_us.jpg') ?>" alt="Children in costumes having fun at the Juniorun Costume Run" loading="lazy" style="object-position:center 20%">
            </div>
            <figcaption>Fun first, time second</figcaption>
        </figure>
        <div>
            <p class="km" data-aos="fade-up">Getting Your Child Started</p>
            <h2 data-aos="fade-up">Four easy first steps</h2>
            <ol class="steps">
                <li data-aos="fade-up" data-aos-delay="0">Start with short, fun runs and play-based games.</li>
                <li data-aos="fade-up" data-aos-delay="100">Let your child choose the pace. Fun first, time second.</li>
                <li data-aos="fade-up" data-aos-delay="200">Run together as a family where the event allows it.</li>
                <li data-aos="fade-up" data-aos-delay="300">Join a school running event or a Juniorun race near you.</li>
            </ol>
        </div>
    </div>
</section>

<!-- <section class="fk-cta">
    <div class="wrap">
        <h2 data-aos="fade-up">Fit Kid. Healthy Adult.</h2>
        <a class="btn pri" href="juniorun-homepage-kids.html#register" data-aos="zoom-in" data-aos-delay="150">Register Now</a>
    </div>
</section> -->

<?= $this->endSection(); ?>