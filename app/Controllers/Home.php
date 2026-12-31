<?php

namespace App\Controllers;

class Home extends BaseController
{
    
    protected $helpers = ['url', 'form', 'CIMail', 'CIFunctions', 'text', 'pager'];

    public function index(): string
    {
        $data = [
            'pageTitle' => 'Juniorun | Multicity Running Event for Kids in India',
            'metaDescription'=>'Juniorun is the only timed competitive run for juniors in India, a multi-city running event for children of all ages promoting fitness.',
            'metaKeywords'=>'juniorun, multicity running event, running event for children, timed competitive run for juniors, kids running event, junior run, fit kid healthy adult',
        ];
        return view('frontend/pages/home', $data);
    }

    public function disclaimer(): string
    {
        $data = [
            'pageTitle' => 'Disclaimer | Juniorun',
            'metaDescription'=>'',
            'metaKeywords'=>'',
        ];
        return view('frontend/pages/policies/disclaimer', $data);
    }

    public function eventRulesRegulations(): string
    {
        $data = [
            'pageTitle' => 'Event Rules and Regulations | Juniorun',
            'metaDescription'=>'',
            'metaKeywords'=>'',
        ];
        return view('frontend/pages/policies/event_rules_regulations', $data);
    }

    public function privacyPolicy(): string
    {
        $data = [
            'pageTitle' => 'Privacy Policy | Juniorun',
            'metaDescription'=>'',
            'metaKeywords'=>'',
        ];
        return view('frontend/pages/policies/privacy_policy', $data);
    }
    public function aboutJuniorun(): string
    {
        $data = [
            'pageTitle' => 'About Juniorun | Multicity Kids Running Event',
            'metaDescription'=>'Learn about Juniorun, a multi-city running event for children of all age groups and the only timed competitive run for juniors in India.',
            'metaKeywords'=>'juniorun, multicity running event, running event for children, timed kids run, junior running event, kids running event India, kids marathon, promoting fitness in kids, healthy lifestyle for kids, kids fitness, fitness event for kids',
        ];
        return view('frontend/pages/abouts/about_juniorun', $data);
    }

    public function aboutFitKidHealthyAdult(): string
    {
        $data = [
            'pageTitle' => 'Fit Kid. Healthy Adult. | Juniorun',
            'metaDescription'=>'Juniorun promotes fitness among children so that today’s fit kid becomes tomorrow’s healthy adult. Learn why running matters for young people.',
            'metaKeywords'=>'fit kid healthy adult, kids fitness, promoting fitness in kids, healthy lifestyle for kids, fitness event for kids, fit kid, juniorun, running event for children, competitive run for kids, kids running event',
        ];
        return view('frontend/pages/abouts/fit_kid_healthy_adult', $data);
    }

    public function cityEvents(): string
    {
        $data = [
            'pageTitle' => 'Event Gurgaon | Juniorun',
            'metaDescription'=>'Juniorun promotes fitness among children so that today’s fit kid becomes tomorrow’s healthy adult. Learn why running matters for young people.',
            'metaKeywords'=>'fit kid healthy adult, kids fitness, promoting fitness in kids, healthy lifestyle for kids, fitness event for kids, fit kid, juniorun, running event for children, competitive run for kids, kids running event',
        ];
        return view('frontend/pages/city_wise_events_gurgaon', $data);
    }

    public function newDelhiEvents(): string
    {
        $data = [
            'pageTitle' => 'Event New Delhi | Juniorun',
            'metaDescription'=>'Juniorun promotes fitness among children so that today’s fit kid becomes tomorrow’s healthy adult. Learn why running matters for young people.',
            'metaKeywords'=>'fit kid healthy adult, kids fitness, promoting fitness in kids, healthy lifestyle for kids, fitness event for kids, fit kid, juniorun, running event for children, competitive run for kids, kids running event',
        ];
        return view('frontend/pages/city_wise_events', $data);
    }


    public function jaipurEvents(): string
    {
        $data = [
            'pageTitle' => 'Event Jaipur | Juniorun',
            'metaDescription'=>'Juniorun promotes fitness among children so that today’s fit kid becomes tomorrow’s healthy adult. Learn why running matters for young people.',
            'metaKeywords'=>'fit kid healthy adult, kids fitness, promoting fitness in kids, healthy lifestyle for kids, fitness event for kids, fit kid, juniorun, running event for children, competitive run for kids, kids running event',
        ];
        return view('frontend/pages/city_wise_events_jaipur', $data);
    }

     public function events(): string
    {
        $data = [
            'pageTitle' => 'Events - Upcoming Events and Past Events | Juniorun',
            'metaDescription'=>'Juniorun promotes fitness among children so that today’s fit kid becomes tomorrow’s healthy adult. Learn why running matters for young people.',
            'metaKeywords'=>'fit kid healthy adult, kids fitness, promoting fitness in kids, healthy lifestyle for kids, fitness event for kids, fit kid, juniorun, running event for children, competitive run for kids, kids running event',
        ];
        return view('frontend/pages/events', $data);
    }

    public function singleEvent(): string
    {
        $data = [
            'pageTitle' => 'Event Gurgaon | Juniorun',
            'metaDescription'=>'Juniorun promotes fitness among children so that today’s fit kid becomes tomorrow’s healthy adult. Learn why running matters for young people.',
            'metaKeywords'=>'fit kid healthy adult, kids fitness, promoting fitness in kids, healthy lifestyle for kids, fitness event for kids, fit kid, juniorun, running event for children, competitive run for kids, kids running event',
        ];
        return view('frontend/pages/single_event', $data);
    }

    public function bibExpo(): string
    {
        $data = [
            'pageTitle' => 'Bib Expo | Juniorun Gurgaon 2027 Kids Run',
            'metaDescription'=>'Collect your child’s bib and T-shirt for Juniorun Gurgaon 2027. See Bib Expo dates, timing, venue and what to carry.',
            'metaKeywords'=>'fit kid healthy adult, kids fitness, promoting fitness in kids, healthy lifestyle for kids, fitness event for kids, fit kid, juniorun, running event for children, competitive run for kids, kids running event',
        ];
        return view('frontend/pages/runnerInformation/bib_expo', $data);
    }

    public function raceDayInformation(): string
    {
        $data = [
            'pageTitle' => 'Race Day Information | Juniorun Gurgaon 2027',
            'metaDescription'=>'Race day details for Juniorun Gurgaon 2027: venue, flag-off and cut-off times, facilities, baggage and vehicle entry.',
            'metaKeywords'=>'fit kid healthy adult, kids fitness, promoting fitness in kids, healthy lifestyle for kids, fitness event for kids, fit kid, juniorun, running event for children, competitive run for kids, kids running event',
        ];
        return view('frontend/pages/runnerInformation/race_day_information', $data);
    }

    public function faqs(): string
    {
        $data = [
            'pageTitle' => 'Juniorun FAQs | Kids Running Event Questions',
            'metaDescription'=>'Answers about Juniorun Gurgaon: race categories, fees, age, registration dates, prizes and payment modes.',
            'metaKeywords'=>'fit kid healthy adult, kids fitness, promoting fitness in kids, healthy lifestyle for kids, fitness event for kids, fit kid, juniorun, running event for children, competitive run for kids, kids running event',
        ];
        return view('frontend/pages/runnerInformation/faqs', $data);
    }

    public function contactUs(): string
    {
        $data = [
            'pageTitle' => 'Contact Juniorun | GRR Salubrity & Events',
            'metaDescription'=>'Contact Juniorun for registrations, schools, groups and partnerships.',
            'metaKeywords'=>'juniorun, GRR Salubrity & Events, juniorun gurgaon; Gurgaon Road Runners',
        ];
        return view('frontend/pages/contact_us', $data);
    }

}
