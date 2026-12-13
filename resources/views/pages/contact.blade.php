@extends('layouts.app')

@section('landing', 'true')
@section('title', 'Contact Us | ' . config('branding.name'))
@section('meta_description', 'Tell NMS Softwares what you are building. Send a project inquiry or call us directly.')

@php
  $engineeringServices = require resource_path('views/sections/engineering-services.php');
  $services = require resource_path('views/sections/software-services.php');
@endphp

@section('content')
<main id="main-content" tabindex="-1">
  @include('landing.page-banner', [
    'title' => 'Contact Us',
    'heading' => "Let's talk about your project",
    'lead' => 'Tell us what you are building, what needs to change, and where you need support.',
  ])
  @include('sections.contact')
  @include('sections.faq')
</main>
@endsection