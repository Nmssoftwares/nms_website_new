@extends('layouts.app')

@section('landing', 'true')
@section('title', 'Services | ' . config('branding.name'))
@section('meta_description', 'Embedded firmware, PCB design, embedded Linux, industrial IoT, custom software, web, mobile, cloud and AI services from NMS Softwares.')

@php
  $engineeringServices = require resource_path('views/sections/engineering-services.php');
  $services = require resource_path('views/sections/software-services.php');
@endphp

@section('content')
<main id="main-content" tabindex="-1">
  @include('landing.page-banner', [
    'title' => 'Services',
    'heading' => 'Embedded systems to custom software, under one roof',
    'lead' => 'From firmware and PCB design to web, mobile, cloud and AI, pick one service or let us own delivery end to end.',
  ])
  @include('sections.ticker')
  @include('sections.services')
  @include('landing.callout')
</main>
@endsection