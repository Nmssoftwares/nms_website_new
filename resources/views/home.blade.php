@extends('layouts.app')

@section('landing', 'true')
@section('title', 'Embedded Systems Engineering & Custom Software | NMS Softwares')
@section('meta_description', 'NMS Softwares offers embedded firmware development, PCB design, embedded Linux and industrial IoT consulting, plus custom software, web, mobile and AI services.')



@php
  $engineeringServices = require resource_path('views/sections/engineering-services.php');
@endphp

@section('content')
<main id="main-content" tabindex="-1">
  @include('sections.home-hero')
  @include('sections.ticker')
  @include('sections.home-about')
  @include('sections.home-services')
  @include('sections.how-we-work')
  @include('sections.portfolio')
  @include('sections.testimonials')
  @include('landing.team')
  @include('sections.blog')
  @include('landing.callout')
</main>
@endsection