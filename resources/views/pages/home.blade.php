@extends('layouts.app')
@section('title', 'Quietroom')
@section('meta_description', 'Open Quietroom when the campus in Hanoi needs Supplier Manager Education handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Hanoi · Education</p>
<h1>Supplier Manager Education</h1>
<p>Open Quietroom when the campus in Hanoi needs Supplier Manager Education handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietroom keeps</h2>
<p class="lede">These six books are the operating record for Supplier Manager Education. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Supplier Manager Education</h3><p>Learner code, Course, Session date, Present</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Supplier Manager Education</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietroom</h3><p>Currency, Money note, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Phone, Station, Overtime ok, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Supplier Manager Education</h3><p>Supplier contact, Contract until, Quality ok, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietroom</h3><p>Owner, Closed, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@supplier-manager-education.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@supplier-manager-education.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
