@extends('layouts.app')
@section('title', 'Fieldfield')
@section('meta_description', 'In Dublin, Fieldfield runs Agency Dashboard as the daily book of the office, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Professional services</p>
<h1>Agency Dashboard</h1>
<p>In Dublin, Fieldfield runs Agency Dashboard as the daily book of the office, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldfield keeps</h2>
<p class="lede">These six books are the operating record for Agency Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Agency Dashboard</h3><p>Matter, Opened, Hours, Billable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Agency Dashboard</h3><p>Account, Contact, Owner, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldfield</h3><p>Payer, Issued, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Role title, Shift, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Agency Dashboard</h3><p>Item, Supplier SKU, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldfield</h3><p>Owner, Location, What happened, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@agency-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@agency-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
