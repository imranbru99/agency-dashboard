@extends('layouts.app')
@section('title', 'Agency Dashboard')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Dublin, Fieldfield runs Agency Dashboard as the daily book of the office, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Agency Dashboard</h3><p>Matter, Opened, Hours, Billable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Agency Dashboard</h3><p>Account, Contact, Owner, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldfield</h3><p>Payer, Issued, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Role title, Shift, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Agency Dashboard</h3><p>Item, Supplier SKU, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldfield</h3><p>Owner, Location, What happened, File reference</p></div></a></div>
</div></section>
@endsection
