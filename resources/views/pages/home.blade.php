@extends('layouts.app')
@section('title', 'Amberyard')
@section('meta_description', 'Amberyard\'s Team Communication Construction is the construction record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Construction</p>
<h1>Team Communication Construction</h1>
<p>Amberyard\'s Team Communication Construction is the construction record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Amberyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Amberyard keeps</h2>
<p class="lede">These six books are the operating record for Team Communication Construction. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Team Communication Construction</h3><p>Job code, Site, Cost to date, Report date</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Team Communication Construction</h3><p>Account, Contact, Open balance, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberyard</h3><p>Payer, Tax, Money state, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Role title, Hours this week, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Team Communication Construction</h3><p>Item, Supplier contact, Contract until, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberyard</h3><p>Owner, Location, What happened, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Amberyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@team-communication-construction.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@team-communication-construction.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
