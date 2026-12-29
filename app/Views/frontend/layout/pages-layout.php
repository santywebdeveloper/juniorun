<!DOCTYPE html>

<html lang="en-IN">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1, viewport-fit=cover" name="viewport"/>
    <title><?= isset($pageTitle) ? $pageTitle : 'Juniorun | Multicity Running Event for Kids in India' ?></title>
    <meta name="claude:search" content="Kids-friendly homepage for Juniorun, a multi-city timed running event for children in India. Playful navy, hot pink, sunshine yellow and cream design with real kids photos, race categories, past events in Gurgaon, New Delhi and Jaipur, and FAQs. Similar to a kids fun-run landing page."/>
    <meta name="description" content="<?= isset($metaDescription) ? $metaDescription : ''; ?>" />
    <meta name="keywords" content="<?= isset($metaKeywords) ? $metaKeywords : ''; ?>" />
    <meta content="#1B1538" name="theme-color"/>
    <link href="<?= current_url(); ?>" rel="canonical"/>
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>">
    
    <?= $this->renderSection('page_meta'); ?>

    <meta content="Juniorun | Multicity Running Event for Kids in India" property="og:title"/>
    <meta content="The only timed competitive run for juniors in India. Gurgaon, New Delhi, Jaipur." property="og:description"/>
    <meta content="website" property="og:type"/><meta content="https://www.juniorun.com/" property="og:url"/><meta content="en_IN" property="og:locale"/>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&amp;family=DM+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
    <script type="application/ld+json">
    {"@context":"https://schema.org","@graph":[{"@type":"SportsOrganization","name":"Juniorun","url":"https://www.juniorun.com/","slogan":"Fit Kid, Healthy Adult","description":"Multi-city running event exclusively designed for children of all age groups to raise awareness and promote fitness.","sport":"Running","telephone":"+91-9818616017","parentOrganization":{"@type":"Organization","name":"GRR Salubrity & Events Pvt. Ltd"},"address":{"@type":"PostalAddress","streetAddress":"A-1/46 LG, Sushant Lok-2, Sector-55, Golf Course Road","addressLocality":"Gurugram","addressRegion":"Haryana","addressCountry":"IN"},"sameAs":["https://www.facebook.com/Juniorun2016/","https://www.instagram.com/juniorungrr/","https://www.youtube.com/channel/UCdeHN7BdyTQNQrC5RcWexZw"]},
    {"@type":"WebSite","name":"Juniorun","url":"https://www.juniorun.com/"}]}
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet"/>
    <link rel="stylesheet" href="<?= base_url(); ?>public/frontend/css/style.css" id="main-styles-link">
    <?= $this->renderSection('stylesheets'); ?>
</head>
<body>
    <?php include('inc/header.php'); ?>

    <main id="main">
        <?= $this->renderSection('content'); ?>
    </main>

    <?php include('inc/footer.php'); ?>

    <!-- <div class="m-bar">
        <a class="btn pri" href="#register">Register Now</a>
        <a class="btn" href="#events">Events</a>
        <a class="btn" href="https://wa.me/919818616017">WhatsApp</a>
    </div> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>AOS.init({duration:800,easing:"ease-out-cubic",once:true,offset:70,disable:function(){return matchMedia("(prefers-reduced-motion: reduce)").matches}});</script>
    <script src="<?= base_url('public/'); ?>frontend/js/scripts.js" defer></script>
    <?= $this->renderSection('scripts'); ?>
</body>
</html>
