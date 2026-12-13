@extends('layouts.app')

@section('landing', 'true')
@section('title', 'Embedded Systems Engineering & Custom Software | NMS Softwares')
@section('meta_description', 'NMS Softwares offers embedded firmware development, PCB design, embedded Linux and industrial IoT consulting, plus custom software, web, mobile and AI services.')

@section('head')
<link rel="preload" as="image" fetchpriority="high" href="{{ asset('images/backgrounds/firmware-bench-amber.webp') }}">
@endsection

@php
  $engineeringServices = require resource_path('views/sections/engineering-services.php');
  $services = [
    ['code', 'Custom Software Development', 'Build software around your workflows, integrate it with your systems, and modernize the applications your business depends on.',
      ['Custom Application Development', 'Legacy System Modernization', 'Software Integration', 'Quality Assurance & Testing']],
    ['window', 'Web Development', 'Build responsive websites and web applications that work across devices and connect to the tools your business already uses.',
      ['Responsive Websites', 'E-Commerce Solutions', 'Progressive Web Apps', 'API Integration']],
    ['mobile', 'Mobile App Development', 'Design and ship native or cross-platform apps built around the tasks customers and employees need to complete on the go.',
      ['iOS & Android Apps', 'Cross-Platform Apps', 'UI/UX Implementation', 'App Maintenance & Support']],
    ['compass', 'IT Consulting', 'Assess your systems, agree on priorities, and create a practical technology roadmap for your business.',
      ['Technology Strategy', 'Digital Transformation', 'IT Infrastructure Planning', 'Security Assessment']],
    ['chart', 'Data Analytics & BI', 'Turn survey responses and operational data into reports, dashboards, and forecasts people can use to make decisions.',
      ['Business Intelligence', 'Data Visualization', 'Predictive Analytics', 'Real-Time Dashboards']],
    ['cloud', 'Cloud Solutions', 'Plan your cloud migration, build cloud-native applications, and set up repeatable deployments with DevOps.',
      ['Cloud Migration', 'Cloud-Native Development', 'DevOps Implementation', 'Cloud Optimization']],
    ['cpu', 'AI & Machine Learning', 'Use AI and machine learning to extract insights from your data and automate work across business processes.',
      ['Machine Learning Models', 'Natural Language Processing', 'Computer Vision', 'AI-Powered Automation']],
    ['workflow', 'Robotics & Automation', 'Integrate industrial robotics and control systems to streamline manufacturing workflows and improve visibility on the floor.',
      ['PLC Programming & Integration', 'Industrial Robotics Control', 'SCADA Development', 'Process Automation']],
  ];
@endphp

@section('content')
<main id="main-content" tabindex="-1">
  @include('sections.hero')
  @include('sections.about')
  @include('sections.what-we-do')
  @include('sections.services')
  @include('sections.portfolio')
  @include('sections.testimonials')
  @include('landing.team')
  @include('sections.blog')
  @include('sections.contact')
  @include('landing.callout')
</main>
@endsection
