@extends('layouts.app')
@section('title', 'Vividworks')
@section('meta_description', 'In Austin, Vividworks runs Loyalty Program Food as the daily book of the kitchen, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Austin · Restaurant</p>
<h1>Loyalty Program Food</h1>
<p>In Austin, Vividworks runs Loyalty Program Food as the daily book of the kitchen, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividworks keeps</h2>
<p class="lede">These six books are the operating record for Loyalty Program Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Loyalty Program Food</h3><p>Member code, Points, Tier, Reward ready</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Loyalty Program Food</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividworks</h3><p>Money record, Due, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Person, Hourly rate, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Loyalty Program Food</h3><p>Supplier, Pack quantity, Supplier contact, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividworks</h3><p>Entry, Location, Follow up, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@loyalty-program-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@loyalty-program-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
