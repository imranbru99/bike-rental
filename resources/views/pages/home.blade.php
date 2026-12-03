@extends('layouts.app')
@section('title', 'Crownhall')
@section('meta_description', 'Crownhall\'s Bike Rental is the local business record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Colombo · Local business</p>
<h1>Bike Rental</h1>
<p>Crownhall\'s Bike Rental is the local business record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Crownhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Crownhall keeps</h2>
<p class="lede">These six books are the operating record for Bike Rental. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Bike Rental</h3><p>Job title, Booked for, Charge, Desk note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Bike Rental</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crownhall</h3><p>Reference, Receipt sent, Currency, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Phone, Hours this week, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Bike Rental</h3><p>Supplier contact, Contract until, Supply note, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crownhall</h3><p>Witness, Minutes, Visible to the team, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Crownhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@bike-rental.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@bike-rental.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
