@extends('layouts.app')
@section('title', 'Bike Rental')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Crownhall\'s Bike Rental is the local business record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Bike Rental</h3><p>Job title, Booked for, Charge, Desk note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Bike Rental</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crownhall</h3><p>Reference, Receipt sent, Currency, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Phone, Hours this week, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Bike Rental</h3><p>Supplier contact, Contract until, Supply note, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crownhall</h3><p>Witness, Minutes, Visible to the team, Follow up</p></div></a></div>
</div></section>
@endsection
