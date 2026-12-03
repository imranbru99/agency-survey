@extends('layouts.app')
@section('title', 'Primefield')
@section('meta_description', 'Primefield keeps Agency Survey on one screen so a professional services team in Warsaw can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Professional services</p>
<h1>Agency Survey</h1>
<p>Primefield keeps Agency Survey on one screen so a professional services team in Warsaw can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primefield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primefield keeps</h2>
<p class="lede">These six books are the operating record for Agency Survey. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Agency Survey</h3><p>Matter, Opened, Hours, Matter note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Agency Survey</h3><p>Account, Contact, Owner, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primefield</h3><p>Payer, Issued, Paid, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Role title, Shift, Review, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Agency Survey</h3><p>Item, Pack quantity, Last cost, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primefield</h3><p>Owner, Follow up, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primefield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@agency-survey.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@agency-survey.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
