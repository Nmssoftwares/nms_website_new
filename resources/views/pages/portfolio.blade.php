@extends('layouts.app')

@section('landing', 'true')
@section('title', 'Portfolio | ' . config('branding.name'))
@section('meta_description', 'Selected projects delivered by NMS Softwares across web, software and embedded systems.')

@section('content')
<main id="main-content" tabindex="-1">
  @include('landing.page-banner', [
    'title' => 'Portfolio',
    'heading' => 'Work we are proud of',
    'lead' => 'A selection of projects we have designed, built and shipped for our clients.',
  ])
  @include('sections.portfolio')
  @include('landing.callout')
</main>
@endsection