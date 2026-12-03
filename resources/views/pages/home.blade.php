@extends('layouts.app')
@section('title', 'Swiftline')
@section('meta_description', 'Swiftline keeps Weekly Transport Review on one screen so a transport team in Berlin can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Berlin · Transport</p>
<h1>Weekly Transport Review</h1>
<p>Swiftline keeps Weekly Transport Review on one screen so a transport team in Berlin can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swiftline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swiftline keeps</h2>
<p class="lede">These six books are the operating record for Weekly Transport Review. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Weekly Transport Review</h3><p>Unit, Plate, Delivered, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Weekly Transport Review</h3><p>Account, Contact, Credit ok, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftline</h3><p>Money record, Payer, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Person, Role title, Hourly rate, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Weekly Transport Review</h3><p>Supplier, Item, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftline</h3><p>Entry, Happened, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swiftline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@weekly-transport-review.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@weekly-transport-review.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
