@extends('layouts.app')
@section('title', 'Driftroom')
@section('meta_description', 'School Survey at Driftroom is how a Santiago campus opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Education</p>
<h1>School Survey</h1>
<p>School Survey at Driftroom is how a Santiago campus opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Driftroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Driftroom keeps</h2>
<p class="lede">These six books are the operating record for School Survey. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>School Survey</h3><p>Learner code, Course, Session date, Class note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · School Survey</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Driftroom</h3><p>Reference, Receipt sent, Late fee, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Station, Skill, Emergency contact, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · School Survey</h3><p>Supplier contact, Minimum order, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Driftroom</h3><p>Location, Follow up, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Driftroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@school-survey.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@school-survey.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
