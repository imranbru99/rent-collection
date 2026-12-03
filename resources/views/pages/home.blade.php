@extends('layouts.app')
@section('title', 'Cedartable')
@section('meta_description', 'Cedartable keeps Rent Collection on one screen so a real estate team in Osaka can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Real estate</p>
<h1>Rent Collection</h1>
<p>Cedartable keeps Rent Collection on one screen so a real estate team in Osaka can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cedartable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cedartable keeps</h2>
<p class="lede">These six books are the operating record for Rent Collection. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Rent Collection</h3><p>Property, Address, Agent, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Rent Collection</h3><p>Account, Contact, Customer since, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedartable</h3><p>Reference, Money note, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Phone, Hired, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Rent Collection</h3><p>Supplier contact, Minimum order, Quality ok, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedartable</h3><p>Location, What happened, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cedartable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@rent-collection.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@rent-collection.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
