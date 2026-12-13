@extends('layouts.app')

@section('landing', 'true')
@section('title', 'About Us | ' . config('branding.name'))
@section('meta_description', 'Learn about NMS Softwares: who we are, how we deliver, and what our clients say about working with us.')

@section('content')
<main id="main-content" tabindex="-1">
  @include('landing.page-banner', [
    'title' => 'About Us',
    'heading' => 'Engineers, designers and data people building things that last',
    'lead' => 'We help businesses build software, modernize systems and turn data into decisions.',
  ])
  @include('sections.about')
  @include('sections.how-we-work')
  @include('sections.what-we-do')
  @include('sections.testimonials')
  @include('sections.faq')
  @include('landing.callout')
</main>
@endsection