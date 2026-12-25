@extends('user.partership.layout', ['partnershipPage' => 21, 'models' => array_filter(config('partnership.models'), fn ($model) => $model['type'] === 'reseller')])

@section('seo')
  @include('components.seo.seo-meta', [
    'title' => 'Digital Signage Reseller Program | The Locads',
    'description' => 'Sell The Locads digital signage hardware and software through our Authorized, Premium, or Strategic Reseller program.',
    'canonical' => url()->current(),
  ])
@endsection

@section('partnership-heading', 'The Locads')
@section('partnership-heading-accent', 'Reseller Model')
@section('partnership-intro', 'Sell The Locads digital signage solutions and earn attractive margins.')
@section('partnership-cta', 'Apply to Become a Reseller')
@section('partnership-models-heading', 'Types of Resellers & Key Features')
@section('partnership-models-intro', 'Ideal for IT dealers, AV integrators, system integrators, digital agencies, and sales partners.')
