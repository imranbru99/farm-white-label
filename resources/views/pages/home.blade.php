@extends('layouts.app')
@section('title', 'Juniperpost')
@section('meta_description', 'For agriculture in Nairobi, Juniperpost uses Farm White Label instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Agriculture</p>
<h1>Farm White Label</h1>
<p>For agriculture in Nairobi, Juniperpost uses Farm White Label instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperpost keeps</h2>
<p class="lede">These six books are the operating record for Farm White Label. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm White Label</h3><p>Field, Crop or herd, Field note, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm White Label</h3><p>Account, Contact, Account note, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperpost</h3><p>Money record, Issued, Net, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Person, Shift, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm White Label</h3><p>Supplier, Supplier SKU, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperpost</h3><p>Entry, Owner, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-white-label.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-white-label.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
