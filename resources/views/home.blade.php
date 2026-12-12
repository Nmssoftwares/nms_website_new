@extends('layouts.app')

@section('landing', 'true')
@section('title', 'NMS Softwares | Custom Software, AI & Digital Transformation')
@section('meta_description', 'NMS Softwares and Innovation India Pvt. Ltd. builds custom software, web and mobile apps, data science and AI solutions for businesses.')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
@endpush

@push('vendor-scripts')
<script src="{{ asset('js/landing.js') }}?v={{ filemtime(public_path('js/landing.js')) }}" defer></script>
@endpush

@php
  $services = [
    ['code', 'Custom Software Development', 'Build software around your workflows, integrate it with your systems, and modernize the applications your business depends on.',
      ['Custom Application Development', 'Legacy System Modernization', 'Software Integration', 'Quality Assurance & Testing'], 'Operations Workspace', ['Workflows', 'Integrations', 'Reports']],
    ['window', 'Web Development', 'Build responsive websites and web applications that work across devices and connect to the tools your business already uses.',
      ['Responsive Websites', 'E-Commerce Solutions', 'Progressive Web Apps', 'API Integration'], 'Client Portal', ['Accounts', 'Orders', 'Reports']],
    ['mobile', 'Mobile App Development', 'Design and ship native or cross-platform apps built around the tasks customers and employees need to complete on the go.',
      ['iOS & Android Apps', 'Cross-Platform Apps', 'UI/UX Implementation', 'App Maintenance & Support'], 'Mobile Workspace', ['Activity', 'Tasks', 'Insights']],
    ['compass', 'IT Consulting', 'Assess your systems, agree on priorities, and create a practical technology roadmap for your business.',
      ['Technology Strategy', 'Digital Transformation', 'IT Infrastructure Planning', 'Security Assessment'], 'Technology Roadmap', ['Discovery', 'Planning', 'Delivery']],
    ['chart', 'Data Analytics & BI', 'Turn survey responses and operational data into reports, dashboards, and forecasts people can use to make decisions.',
      ['Business Intelligence', 'Data Visualization', 'Predictive Analytics', 'Real-Time Dashboards'], 'Analytics Workspace', ['Data Sources', 'Dashboards', 'Forecasts']],
    ['cloud', 'Cloud Solutions', 'Plan your cloud migration, build cloud-native applications, and set up repeatable deployments with DevOps.',
      ['Cloud Migration', 'Cloud-Native Development', 'DevOps Implementation', 'Cloud Optimization'], 'Cloud Console', ['Environments', 'Deployments', 'Monitoring']],
    ['cpu', 'AI & Machine Learning', 'Use AI and machine learning to extract insights from your data and automate work across business processes.',
      ['Machine Learning Models', 'Natural Language Processing', 'Computer Vision', 'AI-Powered Automation'], 'Model Workspace', ['Datasets', 'Models', 'Evaluation']],
    ['workflow', 'Robotics & Automation', 'Integrate industrial robotics and control systems to streamline manufacturing workflows and improve visibility on the floor.',
      ['PLC Programming & Integration', 'Industrial Robotics Control', 'SCADA Development', 'Process Automation'], 'Control Center', ['Equipment', 'Processes', 'Telemetry']],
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
