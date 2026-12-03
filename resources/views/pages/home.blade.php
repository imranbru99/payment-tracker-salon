@extends('layouts.app')
@section('title', 'Nimbusfield')
@section('meta_description', 'In Auckland, Nimbusfield runs Payment Tracker Salon as the daily book of the salon, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Salon and wellness</p>
<h1>Payment Tracker Salon</h1>
<p>In Auckland, Nimbusfield runs Payment Tracker Salon as the daily book of the salon, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbusfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbusfield keeps</h2>
<p class="lede">These six books are the operating record for Payment Tracker Salon. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Payment Tracker Salon</h3><p>Service, Stylist, Retail added, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Payment Tracker Salon</h3><p>Account, Contact, Owner, Tax</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbusfield</h3><p>Payer, Due, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Role title, Hourly rate, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Payment Tracker Salon</h3><p>Item, Last cost, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbusfield</h3><p>Location, Closed, What happened, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbusfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@payment-tracker-salon.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@payment-tracker-salon.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
